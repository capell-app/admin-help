<?php

declare(strict_types=1);

return [
    'screen_help' => [
        'label' => 'Admin Help: screen help available',
        'passed' => 'Help is registered for all :count built-in admin screens.',
        'failed' => 'Help is missing or untranslated for these screens: :routes.',
        'remediation' => 'Make sure the Admin Help service provider is loaded and its language files are published or up to date.',
    ],
];
