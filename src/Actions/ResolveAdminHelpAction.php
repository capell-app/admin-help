<?php

declare(strict_types=1);

namespace Capell\AdminHelp\Actions;

use Capell\Admin\Support\Embedded\CapellScreen;
use Capell\AdminHelp\Data\AdminHelpEntryData;
use Capell\AdminHelp\Support\AdminHelpRegistry;
use Capell\Core\Enums\Install\InstallMode;
use Illuminate\Http\Request;
use Illuminate\Routing\Route as MatchedRoute;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Lorisleiva\Actions\Concerns\AsFake;
use Lorisleiva\Actions\Concerns\AsObject;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/** @method static ?AdminHelpEntryData run() */
final class ResolveAdminHelpAction
{
    use AsFake;
    use AsObject;

    public function __construct(private readonly AdminHelpRegistry $registry) {}

    public function handle(): ?AdminHelpEntryData
    {
        $route = $this->route();
        $name = $route?->getName();

        // The panel may be the application's own, with screens of its own under the same names.
        if ($name === null || (InstallMode::isEmbedded() && ! CapellScreen::isCapellRoute($route))) {
            return null;
        }

        return $this->registry->get($name);
    }

    /**
     * The help hook renders inside the page component, so it runs again on every Livewire update (table search, sort,
     * filters), where the current route is `livewire.update`. Resolve the page the update belongs to instead, or the
     * note would vanish after the first interaction.
     *
     * The snapshot path is relative to the application root, so it is matched against the current scheme and host
     * rather than a generated URL, which carries the subdirectory of an install served from one.
     */
    private function route(): ?MatchedRoute
    {
        if (! Livewire::isLivewireRequest()) {
            return Route::current();
        }

        $page = $this->snapshotPage();

        if ($page === null) {
            return null;
        }

        try {
            return Route::getRoutes()
                ->match(Request::create(request()->getSchemeAndHttpHost() . '/' . ltrim($page['path'], '/'), $page['method']));
        } catch (NotFoundHttpException|MethodNotAllowedHttpException|BadRequestException) {
            return null;
        }
    }

    /**
     * The snapshot is sent by the browser, so only a well-formed page reference is trusted.
     *
     * @return array{path: string, method: string}|null
     */
    private function snapshotPage(): ?array
    {
        $raw = request()->input('components.0.snapshot');

        if (! is_string($raw)) {
            return null;
        }

        $snapshot = json_decode($raw, true);
        $path = data_get($snapshot, 'memo.path');
        $method = data_get($snapshot, 'memo.method', 'GET');

        return is_string($path) && is_string($method) ? ['path' => $path, 'method' => $method] : null;
    }
}
