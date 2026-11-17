<?php

declare(strict_types=1);

namespace Capell\AdminHelp\Actions;

use Capell\AdminHelp\Data\AdminHelpEntryData;
use Capell\AdminHelp\Support\AdminHelpRegistry;
use Illuminate\Http\Request;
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
        $route = $this->routeName();

        return $route === null ? null : $this->registry->get($route);
    }

    /**
     * The help hook renders inside the page component, so it runs again on every Livewire update (table search, sort,
     * filters), where the current route is `livewire.update`. Resolve the page the update belongs to instead, or the
     * note would vanish after the first interaction.
     *
     * The snapshot path is relative to the application root, so it is matched against the current scheme and host
     * rather than a generated URL, which carries the subdirectory of an install served from one.
     */
    private function routeName(): ?string
    {
        if (! Livewire::isLivewireRequest()) {
            return Route::currentRouteName();
        }

        $page = $this->snapshotPage();

        if ($page === null) {
            return null;
        }

        try {
            return Route::getRoutes()
                ->match(Request::create(request()->getSchemeAndHttpHost() . '/' . ltrim($page['path'], '/'), $page['method']))
                ->getName();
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
