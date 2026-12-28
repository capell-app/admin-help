<?php

declare(strict_types=1);

namespace Capell\AdminHelp\Support;

use Capell\Admin\Support\AdminPanelEntrypoint;
use Capell\AdminHelp\Data\AdminHelpAnswerData;
use Capell\AdminHelp\Data\AdminHelpEntryData;
use Capell\Core\Support\Registries\AbstractKeyedRegistry;

/**
 * Screen help keyed by admin route name.
 *
 * Packages contribute help for their own screens, or extra answers for an
 * existing screen, from a service provider. Resolving the registry by class
 * name through `afterResolving()` needs no dependency on this package: when it
 * is not installed the registry is never resolved and the callback never runs.
 *
 *     $this->app->afterResolving('Capell\AdminHelp\Support\AdminHelpRegistry', function (object $registry): void {
 *         $registry->register(AdminHelpRegistry::routeFor('resources.navigations.index'), new AdminHelpEntryData(...));
 *         $registry->addAnswers(AdminHelpRegistry::routeFor('resources.pages.index'), new AdminHelpAnswerData(...));
 *     });
 *
 * @extends AbstractKeyedRegistry<AdminHelpEntryData>
 */
final class AdminHelpRegistry extends AbstractKeyedRegistry
{
    /** The name help is kept under for a screen such as `resources.pages.index`, whatever panel serves it. */
    public static function routeFor(string $screen): string
    {
        return 'filament.' . AdminPanelEntrypoint::PANEL . '.' . $screen;
    }

    public function register(string $route, AdminHelpEntryData $entry): void
    {
        $this->setItem($this->canonical($route), $entry);
    }

    /**
     * Append answers to a screen that already has help. Returns false when the
     * route has no entry, so a contributor never creates a titleless drawer.
     */
    public function addAnswers(string $route, AdminHelpAnswerData ...$answers): bool
    {
        $route = $this->canonical($route);
        $entry = $this->getItem($route);

        if ($entry === null) {
            return false;
        }

        $this->setItem($route, $entry->withAnswers(...$answers));

        return true;
    }

    public function get(string $route): ?AdminHelpEntryData
    {
        return $this->getItem($this->canonical($route));
    }

    /** The same screen has another route name in an application's own panel; its help is kept once. */
    private function canonical(string $route): string
    {
        $prefix = 'filament.' . AdminPanelEntrypoint::panel() . '.';

        return str_starts_with($route, $prefix) ? self::routeFor(substr($route, strlen($prefix))) : $route;
    }
}
