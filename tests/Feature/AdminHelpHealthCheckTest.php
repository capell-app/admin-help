<?php

declare(strict_types=1);

use Capell\AdminHelp\Health\AdminHelpHealthCheck;
use Capell\AdminHelp\Support\AdminHelpRegistry;
use Capell\AdminHelp\Support\CoreAdminHelpEntries;

it('passes when help is registered for every built-in admin screen', function (): void {
    $result = AdminHelpHealthCheck::runDiagnostics()->sole();

    expect(AdminHelpHealthCheck::passed())->toBeTrue()
        ->and($result->id)->toBe('admin-help.package-health')
        ->and($result->evidence['screens'])->toBe(count(CoreAdminHelpEntries::entries()))
        ->and($result->evidence['missing'])->toBe([]);
});

it('fails and names the screens when help is missing', function (): void {
    app()->scoped(AdminHelpRegistry::class, static fn (): AdminHelpRegistry => new AdminHelpRegistry);

    $result = AdminHelpHealthCheck::runDiagnostics()->sole();

    expect(AdminHelpHealthCheck::passed())->toBeFalse()
        ->and($result->evidence['missing'])->toBe(array_keys(CoreAdminHelpEntries::entries()))
        ->and($result->remediation)->not->toBeNull();
});

it('declares its API compatibility', function (): void {
    expect(AdminHelpHealthCheck::compatibleCapellApiVersion())->toBe('^1.0');
});
