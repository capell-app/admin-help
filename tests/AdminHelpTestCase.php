<?php

declare(strict_types=1);

namespace Capell\AdminHelp\Tests;

use Capell\AdminHelp\Providers\AdminHelpServiceProvider;
use Capell\Core\Facades\CapellCore;
use Capell\Tests\Packages\PackagesTestCase;
use Illuminate\Foundation\Application;
use Override;

abstract class AdminHelpTestCase extends PackagesTestCase
{
    /**
     * @param  Application  $app
     * @return class-string[]
     */
    #[Override]
    protected function getPackageProviders(mixed $app): array
    {
        return [
            ...parent::getPackageProviders($app),
            AdminHelpServiceProvider::class,
        ];
    }

    /**
     * @param  Application  $app
     */
    #[Override]
    protected function getEnvironmentSetUp(mixed $app): void
    {
        parent::getEnvironmentSetUp($app);

        CapellCore::forcePackageInstalled(AdminHelpServiceProvider::$packageName);
    }

    #[Override]
    protected function getPackageServiceName(): string
    {
        return 'capell-admin-help';
    }
}
