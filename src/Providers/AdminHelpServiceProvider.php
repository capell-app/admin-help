<?php

declare(strict_types=1);

namespace Capell\AdminHelp\Providers;

use Capell\Admin\Facades\CapellAdmin;
use Capell\AdminHelp\Actions\BuildAdminHelpPanelAction;
use Capell\AdminHelp\Support\AdminHelpRegistry;
use Capell\AdminHelp\Support\CoreAdminHelpEntries;
use Capell\Core\Enums\Install\InstallMode;
use Capell\Core\Support\Packages\AbstractPackageServiceProvider;
use Filament\Support\Facades\FilamentView;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Override;
use Spatie\LaravelPackageTools\Package;

final class AdminHelpServiceProvider extends AbstractPackageServiceProvider
{
    /** The id of the help on the page, which the user menu's entry points at. */
    public const string PANEL_ID = 'capell-admin-help';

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
        // One place for every screen: the user menu, whose entry opens the help at the top of the page content.
        CapellAdmin::registerUserMenuItem(
            key: 'capell-admin-help.screen',
            label: static fn (): string => (string) __('capell-admin-help::help.heading'),
            icon: Heroicon::OutlinedQuestionMarkCircle,
            url: '#' . self::PANEL_ID,
            visible: static fn (): bool => BuildAdminHelpPanelAction::run() !== null,
            sort: 890,
            group: 'help',
        );

        // Inside a host's own panel the user menu is the host's, so there a ? stands by the page title.
        FilamentView::registerRenderHook(
            PanelsRenderHook::PAGE_HEADER_HEADING_AFTER,
            static fn (): ?View => ! InstallMode::isEmbedded() || BuildAdminHelpPanelAction::run() === null ? null : view('capell-admin-help::components.admin-help-trigger'),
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
