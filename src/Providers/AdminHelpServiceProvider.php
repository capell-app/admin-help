<?php

declare(strict_types=1);

namespace Capell\AdminHelp\Providers;

use Capell\AdminHelp\Actions\BuildAdminHelpPanelAction;
use Capell\AdminHelp\Support\AdminHelpRegistry;
use Capell\AdminHelp\Support\CoreAdminHelpEntries;
use Capell\Core\Support\Packages\AbstractPackageServiceProvider;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Override;
use Spatie\LaravelPackageTools\Package;

final class AdminHelpServiceProvider extends AbstractPackageServiceProvider
{
    public static string $name = 'capell-admin-help';

    public static string $packageName = 'capell-app/admin-help';

    #[Override]
    public function configurePackage(Package $package): void
    {
        $package
            ->name(self::$name)
            ->hasViews()
            ->hasTranslations();
    }

    #[Override]
    public function packageRegistered(): void
    {
        $this->app->scoped(AdminHelpRegistry::class, static function (): AdminHelpRegistry {
            $registry = new AdminHelpRegistry;
            CoreAdminHelpEntries::register($registry);

            return $registry;
        });
    }

    #[Override]
    protected function bootInstalledRuntime(): void
    {
        // A ? by the page title opens the screen's help, which sits at the top of the page content.
        FilamentView::registerRenderHook(
            PanelsRenderHook::PAGE_HEADER_HEADING_AFTER,
            static fn (): ?View => BuildAdminHelpPanelAction::run() === null ? null : view('capell-admin-help::components.admin-help-trigger'),
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::PAGE_HEADER_WIDGETS_BEFORE,
            static function (): ?View {
                $panel = BuildAdminHelpPanelAction::run();

                return $panel === null ? null : view('capell-admin-help::components.admin-help', ['panel' => $panel]);
            },
        );
    }
}
