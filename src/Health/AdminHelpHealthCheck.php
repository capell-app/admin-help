<?php

declare(strict_types=1);

namespace Capell\AdminHelp\Health;

use Capell\AdminHelp\Support\AdminHelpRegistry;
use Capell\AdminHelp\Support\CoreAdminHelpEntries;
use Capell\Core\Contracts\Extensions\ChecksExtensionHealth;
use Capell\Core\Data\Diagnostics\DoctorCheckResultData;
use Illuminate\Support\Collection;
use Override;

final class AdminHelpHealthCheck implements ChecksExtensionHealth
{
    #[Override]
    public static function compatibleCapellApiVersion(): string
    {
        return '^1.0';
    }

    /** @return Collection<int, DoctorCheckResultData> */
    public static function runDiagnostics(): Collection
    {
        $registry = resolve(AdminHelpRegistry::class);
        $routes = array_keys(CoreAdminHelpEntries::entries());
        $missing = [];
        $untranslated = [];

        foreach ($routes as $route) {
            $entry = $registry->get($route);

            if ($entry === null) {
                $missing[] = $route;

                continue;
            }

            if ($entry->title === '' || str_starts_with($entry->title, 'capell-admin-help::')) {
                $untranslated[] = $route;
            }
        }

        $passed = $missing === [] && $untranslated === [];

        return collect([new DoctorCheckResultData(
            label: (string) __('capell-admin-help::health.screen_help.label'),
            passed: $passed,
            message: $passed
                ? (string) __('capell-admin-help::health.screen_help.passed', ['count' => count($routes)])
                : (string) __('capell-admin-help::health.screen_help.failed', ['routes' => implode(', ', [...$missing, ...$untranslated])]),
            remediation: $passed ? null : (string) __('capell-admin-help::health.screen_help.remediation'),
            id: 'admin-help.package-health',
            evidence: [
                'screens' => count($routes),
                'missing' => $missing,
                'untranslated' => $untranslated,
            ],
        )]);
    }

    public static function passed(): bool
    {
        return self::runDiagnostics()
            ->every(static fn (DoctorCheckResultData $result): bool => $result->passed);
    }
}
