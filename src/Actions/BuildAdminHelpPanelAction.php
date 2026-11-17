<?php

declare(strict_types=1);

namespace Capell\AdminHelp\Actions;

use Capell\Admin\Support\AdminGlossary;
use Capell\AdminHelp\Data\AdminHelpPanelData;
use Lorisleiva\Actions\Concerns\AsFake;
use Lorisleiva\Actions\Concerns\AsObject;

/** @method static ?AdminHelpPanelData run() */
final class BuildAdminHelpPanelAction
{
    use AsFake;
    use AsObject;

    public function handle(): ?AdminHelpPanelData
    {
        $entry = ResolveAdminHelpAction::run();

        return $entry === null
            ? null
            : new AdminHelpPanelData($entry, AdminGlossary::terms());
    }
}
