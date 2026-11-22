<?php

declare(strict_types=1);

return [
    'screen_help' => [
        'label' => 'Admin-Hilfe: Bildschirmhilfe verfügbar',
        'passed' => 'Für alle :count integrierten Admin-Bildschirme ist eine Hilfe registriert.',
        'failed' => 'Für diese Bildschirme fehlt die Hilfe oder sie ist nicht übersetzt: :routes.',
        'remediation' => 'Stellen Sie sicher, dass der Service Provider der Admin-Hilfe geladen ist und seine Sprachdateien veröffentlicht oder aktuell sind.',
    ],
];
