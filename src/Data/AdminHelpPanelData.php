<?php

declare(strict_types=1);

namespace Capell\AdminHelp\Data;

use Spatie\LaravelData\Data;

final class AdminHelpPanelData extends Data
{
    /**
     * @param  list<array{term: string, instead_of: string, meaning: string}>  $glossary  Plain words shown beside the help, in display order.
     */
    public function __construct(
        public AdminHelpEntryData $entry,
        public array $glossary = [],
    ) {}
}
