<?php

declare(strict_types=1);

use Capell\Admin\Filament\Resources\Pages\PageResource;
use Capell\Admin\Support\AdminGlossary;
use Capell\AdminHelp\Actions\ResolveAdminHelpAction;
use Capell\AdminHelp\Data\AdminHelpAnswerData;
use Capell\AdminHelp\Data\AdminHelpEntryData;
use Capell\AdminHelp\Support\AdminHelpRegistry;
use Capell\AdminHelp\Support\CoreAdminHelpEntries;
use Capell\Core\Models\Page;
use Capell\Tests\Support\Concerns\CreatesAdminUser;
use Dom\Element;
use Dom\HTMLDocument;
use Dom\Node;
use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Support\Facades\Route;

uses(CreatesAdminUser::class);

beforeEach(function (): void {
    // The Pages list asks AI Orchestrator whether Create with AI is on, so its settings must exist, as on an install.
    test()->registerAndMigrateSettings(
        ['2026_05_10_190871_01_create_ai-orchestrator_settings'],
        dirname(__DIR__, 3) . '/ai-orchestrator/database/settings',
    );
});

function adminHelpDocument(string $html): HTMLDocument
{
    return HTMLDocument::createFromString($html, LIBXML_NOERROR);
}

/** @return list<string> */
function adminHelpTexts(Element|HTMLDocument $root, string $selector): array
{
    $texts = [];
    foreach ($root->querySelectorAll($selector) as $node) {
        $texts[] = trim((string) $node->textContent);
    }

    return $texts;
}

/** @return array<string, string> glossary term => meaning */
function adminHelpGlossary(): array
{
    $words = [];
    foreach (AdminGlossary::terms() as $word) {
        expect($word['term'])->not->toBeEmpty()
            ->and($word['instead_of'])->not->toBeEmpty()->not->toBe($word['term'])
            ->and($word['meaning'])->not->toBeEmpty();
        $words[$word['term']] = $word['meaning'];
    }

    expect($words)->not->toBeEmpty();

    return $words;
}

it('provides help for every built-in screen route', function (): void {
    $registry = resolve(AdminHelpRegistry::class);

    foreach (array_keys(CoreAdminHelpEntries::entries()) as $route) {
        expect(Route::has($route))->toBeTrue('Missing route: ' . $route);

        $entry = $registry->get($route);
        expect($entry)->toBeInstanceOf(AdminHelpEntryData::class);
        assert($entry instanceof AdminHelpEntryData);
        expect($entry->title)->not->toBeEmpty()
            ->and($entry->summary)->not->toBeEmpty()
            ->and($entry->nextAction)->not->toBeEmpty();
    }

    expect($registry->get('unknown.route'))->toBeNull();
});

it('answers editor tasks on the pages, page editor, media, users and settings screens', function (string $route): void {
    $entry = resolve(AdminHelpRegistry::class)->get($route);
    assert($entry instanceof AdminHelpEntryData);

    expect($entry->answers)->toHaveCount(4);

    $questions = [];
    foreach ($entry->answers as $answer) {
        expect($answer->question)->toEndWith('?')
            ->and($answer->answer)->not->toBeEmpty();
        $questions[] = $answer->question;
    }

    expect(array_unique($questions))->toHaveCount(count($questions));
})->with([
    'pages' => 'filament.admin.resources.pages.index',
    'page editor' => 'filament.admin.resources.pages.edit',
    'media' => 'filament.admin.resources.media.index',
    'users' => 'filament.admin.resources.users.index',
    'settings' => 'filament.admin.pages.settings',
]);

it('sends people to an earlier version by the names the page editor shows', function (string $locale): void {
    app()->setLocale($locale);

    $entry = resolve(AdminHelpRegistry::class)->get('filament.admin.resources.pages.edit');
    assert($entry instanceof AdminHelpEntryData);
    $answer = collect($entry->answers)->firstWhere('question', __('capell-admin-help::help.page_edit.answers.restore_version.question'));
    assert($answer instanceof AdminHelpAnswerData);

    // The box, the link in it and the button beside a version, as Core names them now.
    expect($answer->answer)
        ->toContain((string) __('capell-admin::publish_panel.title'))
        ->toContain((string) __('capell-admin::event-sourcing.version_history'))
        ->toContain((string) __('capell-admin::event-sourcing.rollback_action'))
        ->not->toContain(':');
})->with(['en', 'de']);

it('names the buttons as the screens show them', function (string $locale): void {
    app()->setLocale($locale);

    $answerTo = static function (string $screen, string $question): string {
        $entry = resolve(AdminHelpRegistry::class)->get('filament.admin.' . $screen);
        assert($entry instanceof AdminHelpEntryData);
        $answer = collect($entry->answers)->firstWhere('question', $question);
        assert($answer instanceof AdminHelpAnswerData);

        return $answer->answer;
    };

    expect($answerTo('resources.pages.edit', __('capell-admin-help::help.page_edit.answers.publish.question')))
        ->toContain((string) __('capell-admin::button.publish'), (string) __('capell-admin::button.schedule'))
        ->not->toContain((string) __('capell-admin::publish_panel.publish_now'))
        ->and($answerTo('resources.pages.index', __('capell-admin-help::help.pages.answers.remove_page.question')))
        ->toContain((string) __('capell-admin::media.more'), (string) __('capell-admin::button.delete'))
        ->and($answerTo('resources.media.index', __('capell-admin-help::help.media.answers.upload.question')))
        ->toContain((string) __('capell-admin::media.upload_files'))
        ->and($answerTo('resources.media.index', __('capell-admin-help::help.media.answers.delete_used_file.question')))
        ->toContain((string) __('capell-admin::bulk_actions.media_delete_unused'));
})->with(['en', 'de']);

it('opens the screen help from the user menu, with the screen answers and plain-words glossary', function (callable $url, string $route): void {
    test()->actingAsAdmin();

    $response = $this->get($url());
    $response->assertOk();

    $entry = resolve(AdminHelpRegistry::class)->get($route);
    assert($entry instanceof AdminHelpEntryData);

    $document = adminHelpDocument((string) $response->getContent());

    $roots = $document->querySelectorAll('[data-admin-help]');
    expect($roots->length)->toBe(1);
    $root = $roots->item(0);
    assert($root instanceof Element);

    // One Filament callout, closed until its entry in the user menu opens it.
    expect($root->classList->contains('fi-callout'))->toBeTrue()
        ->and($root->getAttribute('x-data'))->toContain('open: false')
        ->and($root->getAttribute('x-show'))->toBe('open')
        ->and($root->hasAttribute('x-cloak'))->toBeTrue()
        ->and($root->getAttribute('x-on:admin-help-toggle.window'))->toBe('open = $event.detail.open')
        ->and(adminHelpTexts($root, '.fi-callout-heading'))->toContain(__('capell-admin-help::help.heading'))
        ->and(adminHelpTexts($root, '[data-admin-help-close]'))->toBe([__('capell-admin-help::help.hide')]);

    // Hide help closes the panel and puts focus back on the user menu.
    $close = $root->querySelector('[data-admin-help-close]');
    assert($close instanceof Element);
    expect($close->getAttribute('x-on:click'))->toContain("document.querySelector('.fi-user-menu button')")->toEndWith('?.focus()');

    // One entry in the user menu points at the callout, which opens on that click.
    $entries = $document->querySelectorAll('.fi-user-menu a[href$="#' . $root->getAttribute('id') . '"]');
    expect($entries->length)->toBe(1)
        ->and(trim((string) $entries->item(0)?->textContent))->toBe(__('capell-admin-help::help.heading'))
        ->and($root->getAttribute('x-on:click.window.capture'))->toContain('#' . $root->getAttribute('id'))->toContain('open = true')
        ->and($document->querySelector('[data-admin-help-trigger]'))->toBeNull();

    $content = $root->querySelector('[data-admin-help-content]');
    assert($content instanceof Element);
    expect(adminHelpTexts($content, '[data-admin-help-summary]'))->toBe([$entry->summary])
        ->and(adminHelpTexts($content, '[data-admin-help-next]'))->toBe([$entry->nextAction]);

    $answers = $content->querySelectorAll('[data-admin-help-answer]');
    expect($answers->length)->toBe(count($entry->answers));
    foreach ($entry->answers as $index => $answer) {
        $node = $answers->item($index);
        assert($node instanceof Element);
        expect(adminHelpTexts($node, 'summary'))->toBe([$answer->question])
            ->and(adminHelpTexts($node, 'p'))->toBe([$answer->answer]);
    }

    $terms = adminHelpTexts($content, '[data-admin-help-glossary] dt');
    $meanings = adminHelpTexts($content, '[data-admin-help-glossary] dd');
    foreach (adminHelpGlossary() as $term => $meaning) {
        expect($terms)->toContain($term)
            ->and($meanings)->toContain($meaning);
    }
})->with([
    'pages' => [fn (): string => route('filament.admin.resources.pages.index'), 'filament.admin.resources.pages.index'],
    'users' => [fn (): string => route('filament.admin.resources.users.index'), 'filament.admin.resources.users.index'],
    'settings' => [fn (): string => route('filament.admin.pages.settings'), 'filament.admin.pages.settings'],
]);

it('offers Help in the user menu on an edit screen too, and not under More', function (): void {
    test()->actingAsAdmin();
    $page = Page::factory()->withTranslations()->createOne();

    $document = adminHelpDocument((string) $this->get(PageResource::getUrl('edit', ['record' => $page]))->assertOk()->getContent());

    expect($document->querySelectorAll('.fi-user-menu a[href$="#capell-admin-help"]')->length)->toBe(1)
        ->and($document->querySelector('.fi-header-actions-ctn [x-on\\:click*="admin-help-toggle"]'))->toBeNull()
        ->and($document->querySelector('[data-admin-help-trigger]'))->toBeNull()
        ->and($document->querySelectorAll('[data-admin-help]')->length)->toBe(1);
});

it("keeps the ? by the page title inside another application's panel, whose user menu is its own", function (): void {
    config()->set('capell.install.mode', 'embedded');
    test()->actingAsAdmin();

    $document = adminHelpDocument((string) $this->get(route('filament.admin.resources.pages.index'))->assertOk()->getContent());
    $trigger = $document->querySelector('.fi-header-heading + [data-admin-help-trigger]');

    expect($trigger?->getAttribute('aria-label'))->toBe(__('capell-admin-help::help.heading'))
        ->and($trigger?->getAttribute('aria-controls'))->toBe('capell-admin-help')
        ->and($trigger?->getAttribute('x-on:click'))->toContain("\$dispatch('admin-help-toggle'");
});

it('draws no top bar help button or slide-over', function (): void {
    test()->actingAsAdmin();

    $html = (string) $this->get(route('filament.admin.resources.pages.index'))->assertOk()->getContent();
    $document = adminHelpDocument($html);

    expect($document->querySelectorAll('[data-admin-help] .fi-modal, .fi-topbar [data-admin-help-trigger]')->length)->toBe(0)
        ->and($document->querySelectorAll('.fi-topbar [data-admin-help]')->length)->toBe(0);
});

it('places the callout at the top of the page content, before the table', function (): void {
    test()->actingAsAdmin();

    $document = adminHelpDocument((string) $this->get(route('filament.admin.resources.pages.index'))->assertOk()->getContent());

    $root = $document->querySelector('[data-admin-help]');
    $table = $document->querySelector('.fi-ta');
    assert($root instanceof Element && $table instanceof Element);

    expect($root->closest('.fi-page-content'))->not->toBeNull()
        ->and($root->compareDocumentPosition($table) & Node::DOCUMENT_POSITION_FOLLOWING)->toBe(Node::DOCUMENT_POSITION_FOLLOWING)
        ->and($root->closest('.fi-ta'))->toBeNull();
});

it('shows no help callout on a screen without a registered entry', function (): void {
    test()->actingAsAdmin();
    app()->scoped(AdminHelpRegistry::class, static fn (): AdminHelpRegistry => new AdminHelpRegistry);
    app()->forgetScopedInstances();

    $html = (string) $this->get(route('filament.admin.resources.pages.index'))->assertOk()->getContent();

    expect(adminHelpDocument($html)->querySelectorAll('[data-admin-help], [data-admin-help-trigger]')->length)->toBe(0)
        ->and($html)->not->toContain('data-admin-help');
});

it('lets packages add their own screens and extra answers to existing screens', function (): void {
    app()->afterResolving(AdminHelpRegistry::class, function (AdminHelpRegistry $registry): void {
        $registry->register('filament.admin.resources.package-screen.index', new AdminHelpEntryData(
            title: 'Package screen',
            summary: 'Summary',
            nextAction: 'Next',
            answers: [new AdminHelpAnswerData('How do I use it?', 'Like this.')],
        ));
        $registry->addAnswers('filament.admin.resources.pages.index', new AdminHelpAnswerData('How do I add a page to the menu?', 'Open Menus.'));
    });
    app()->forgetScopedInstances();

    $registry = resolve(AdminHelpRegistry::class);
    $pages = $registry->get('filament.admin.resources.pages.index');
    assert($pages instanceof AdminHelpEntryData);

    expect($registry->get('filament.admin.resources.package-screen.index')?->answers)->toHaveCount(1)
        ->and($pages->answers)->toHaveCount(5)
        ->and($pages->answers[4]->question)->toBe('How do I add a page to the menu?')
        ->and($registry->addAnswers('unknown.route', new AdminHelpAnswerData('Q?', 'A.')))->toBeFalse()
        ->and($registry->get('unknown.route'))->toBeNull();
});

it('resolves no help outside a registered route', function (): void {
    expect(ResolveAdminHelpAction::run())->toBeNull();
});

it('keeps resolving help for the page a Livewire update belongs to', function (): void {
    test()->actingAsAdmin();
    Route::middleware('web')->post('/admin-help-update-probe', static function (): string {
        $entry = ResolveAdminHelpAction::run();

        return $entry instanceof AdminHelpEntryData ? $entry->title : 'none';
    })->name('admin-help.update-probe');

    $payload = static fn (string $path): array => ['components' => [['snapshot' => json_encode(['memo' => ['path' => $path, 'method' => 'GET']])]]];
    $pagesPath = ltrim((string) parse_url(route('filament.admin.resources.pages.index'), PHP_URL_PATH), '/');
    $pages = resolve(AdminHelpRegistry::class)->get('filament.admin.resources.pages.index');
    assert($pages instanceof AdminHelpEntryData);

    // A Livewire update names the page it came from in the snapshot; the update route itself has no help.
    $this->withHeaders(['X-Livewire' => 'true'])->post('/admin-help-update-probe', $payload($pagesPath))->assertOk()->assertSee($pages->title, false);
    $this->withHeaders(['X-Livewire' => 'true'])->post('/admin-help-update-probe', $payload('not-a-screen'))->assertOk()->assertSee('none');
    $this->post('/admin-help-update-probe')->assertOk()->assertSee('none');
});

it('keeps resolving help after a Livewire update on an install served from a subdirectory', function (): void {
    test()->actingAsAdmin();
    Route::middleware('web')->post('/admin-help-update-probe', static function (): string {
        // A snapshot path is relative to the application root, while generated URLs carry the subdirectory.
        resolve(UrlGenerator::class)->forceRootUrl('http://localhost/sub');
        $entry = ResolveAdminHelpAction::run();

        return $entry instanceof AdminHelpEntryData ? $entry->title : 'none';
    })->name('admin-help.update-probe');

    $pagesPath = ltrim((string) parse_url(route('filament.admin.resources.pages.index'), PHP_URL_PATH), '/');
    $pages = resolve(AdminHelpRegistry::class)->get('filament.admin.resources.pages.index');
    assert($pages instanceof AdminHelpEntryData);

    $this->withHeaders(['X-Livewire' => 'true'])
        ->post('/admin-help-update-probe', ['components' => [['snapshot' => json_encode(['memo' => ['path' => $pagesPath, 'method' => 'GET']])]]])
        ->assertOk()
        ->assertSee($pages->title, false);
});

it('resolves no help for a Livewire update whose snapshot is not a usable page reference', function (array $payload): void {
    test()->actingAsAdmin();
    Route::middleware('web')->post('/admin-help-update-probe', static function (): string {
        $entry = ResolveAdminHelpAction::run();

        return $entry instanceof AdminHelpEntryData ? $entry->title : 'none';
    })->name('admin-help.update-probe');

    $this->withHeaders(['X-Livewire' => 'true'])->post('/admin-help-update-probe', $payload)->assertOk()->assertSee('none');
})->with([
    'no components' => [[]],
    'components is not a list' => [['components' => 'x']],
    'snapshot is an array' => [['components' => [['snapshot' => ['memo' => ['path' => 'admin']]]]]],
    'snapshot is not JSON' => [['components' => [['snapshot' => 'not json']]]],
    'snapshot has no memo' => [['components' => [['snapshot' => '{}']]]],
    'path is an array' => [['components' => [['snapshot' => '{"memo":{"path":["admin"],"method":"GET"}}']]]],
    'method is an array' => [['components' => [['snapshot' => '{"memo":{"path":"admin","method":["GET"]}}']]]],
    'path is malformed' => [['components' => [['snapshot' => '{"memo":{"path":"admin\\\\evil","method":"GET"}}']]]],
]);

it('lets another package add answers through the registry class name without depending on this package', function (): void {
    app()->afterResolving(AdminHelpRegistry::class, function (AdminHelpRegistry $registry): void {
        $registry->addAnswers('filament.admin.pages.settings', new AdminHelpAnswerData('Where do I find my package settings?', 'Under Settings.'));
    });
    app()->forgetScopedInstances();

    $entry = resolve(AdminHelpRegistry::class)->get('filament.admin.pages.settings');
    assert($entry instanceof AdminHelpEntryData);

    expect($entry->answers)->toHaveCount(5)
        ->and($entry->answers[4]->question)->toBe('Where do I find my package settings?');
});

it('does nothing when the registry class is absent and never loads it to register a callback', function (): void {
    $absent = 'Capell\\AdminHelp\\Tests\\Probe\\AbsentRegistry';
    $loaded = [];
    $spy = static function (string $class) use (&$loaded): void {
        $loaded[] = $class;
    };
    $calls = 0;

    expect(class_exists($absent, false))->toBeFalse();

    spl_autoload_register($spy, true, true);

    try {
        app()->afterResolving($absent, function () use (&$calls): void {
            $calls++;
        });
        // Resolving anything else must neither fire the callback nor try to load the absent class.
        app()->forgetScopedInstances();
        resolve(AdminHelpRegistry::class);
        resolve(stdClass::class);
    } finally {
        spl_autoload_unregister($spy);
    }

    expect($calls)->toBe(0)
        ->and($loaded)->not->toContain($absent)
        ->and(class_exists($absent, false))->toBeFalse();

    // The same registration starts to work once the class exists, so the guard above is not vacuous.
    class_alias(AdminHelpRegistry::class, $absent);
    app()->forgetScopedInstances();
    resolve($absent);

    expect($calls)->toBe(1);
});
