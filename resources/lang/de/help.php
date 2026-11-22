<?php

declare(strict_types=1);

return [
    'heading' => 'Hilfe zu diesem Bildschirm',
    'show' => 'Hilfe anzeigen',
    'hide' => 'Hilfe ausblenden',
    'next_step' => 'Nächster Schritt',
    'glossary' => 'Begriffe, die Ihnen begegnen können',
    'documentation' => 'Dokumentation lesen',
    'answers' => 'Häufige Fragen',
    'pages' => [
        'title' => 'Seiten',
        'summary' => 'Finden und organisieren Sie die Seiten Ihrer Website. Änderungen an einer Seite können beeinflussen, was Besucherinnen und Besucher sehen.',
        'next' => 'Wählen Sie eine Seite aus, um ihren Inhalt zu prüfen.',
        'answers' => [
            'add_page' => [
                'question' => 'Wie füge ich eine Seite hinzu?',
                'answer' => 'Wählen Sie „Neue Seite“, legen Sie fest, welche Art von Seite es sein soll, und geben Sie ihr einen Titel. Sie bleibt ein Entwurf, bis Sie sie veröffentlichen.',
            ],
            'find_page' => [
                'question' => 'Wie finde ich eine Seite?',
                'answer' => 'Geben Sie einen Teil des Titels in das Suchfeld ein. Sie können die Liste außerdem nach Website, Sprache oder Veröffentlichungsstatus filtern.',
            ],
            'move_page' => [
                'question' => 'Wie verschiebe ich eine Seite unter eine andere Seite?',
                'answer' => 'Öffnen Sie die Seite, ändern Sie ihre übergeordnete Seite und speichern Sie. Die Webadresse wird entsprechend angepasst. Sofern automatische Weiterleitungen für Ihre Website nicht deaktiviert sind, legt Capell eine Weiterleitung von der alten Adresse an, die Sie unter „Weiterleitungen“ prüfen können.',
            ],
            'remove_page' => [
                'question' => 'Wie entferne ich eine Seite?',
                'answer' => 'Öffnen Sie die Seite und verschieben Sie sie in den Papierkorb. Besucherinnen und Besucher können sie dann nicht mehr sehen, und Sie können sie unter „Kürzlich gelöscht“ wiederherstellen.',
            ],
        ],
    ],
    'page_edit' => [
        'title' => 'Seite bearbeiten',
        'summary' => 'Ändern Sie den Inhalt und die Einstellungen dieser Seite. Veröffentlichte Änderungen können Besucherinnen und Besucher betreffen.',
        'next' => 'Prüfen Sie Ihre Änderungen und sehen Sie sich die Seite in der Vorschau an, bevor Sie veröffentlichen.',
        'answers' => [
            'change_content' => [
                'question' => 'Wie ändere ich, was Besucherinnen und Besucher sehen?',
                'answer' => 'Bearbeiten Sie den Inhalt und wählen Sie dann „Vorschau“, um ihn zu prüfen. Besucherinnen und Besucher sehen Ihre Änderungen erst, nachdem Sie veröffentlicht haben.',
            ],
            'publish' => [
                'question' => 'Wie veröffentliche ich meine Änderungen?',
                'answer' => 'Wählen Sie „Jetzt veröffentlichen“ oder wählen Sie „Planen“, um zu einem bestimmten Datum und zu einer bestimmten Uhrzeit zu veröffentlichen.',
            ],
            'change_address' => [
                'question' => 'Wie ändere ich die Webadresse der Seite?',
                'answer' => 'Bearbeiten Sie die Seitenadresse unter dem Titel. Sofern automatische Weiterleitungen für Ihre Website nicht deaktiviert sind, legt Capell eine Weiterleitung von der alten Adresse an, damit bestehende Links weiterhin zu dieser Seite führen.',
            ],
            'restore_version' => [
                'question' => 'Wie stelle ich eine frühere Version wieder her?',
                'answer' => 'Wählen Sie oben auf der Seite „Revisionen“, suchen Sie die gewünschte Version aus und stellen Sie sie wieder her. Ihre aktuelle Version bleibt ebenfalls in der Liste erhalten.',
            ],
        ],
    ],
    'media' => [
        'title' => 'Medien',
        'summary' => 'Finden Sie Bilder und Dateien, die auf Ihrer Website verwendet werden. Das Entfernen einer Datei kann Seiten betreffen, die sie verwenden.',
        'next' => 'Wählen Sie eine Datei aus, um ihre Details und Verwendung zu prüfen.',
        'answers' => [
            'upload' => [
                'question' => 'Wie füge ich ein Bild oder eine Datei hinzu?',
                'answer' => 'Wählen Sie „Hochladen“ und anschließend die Datei aus. Danach können Sie sie auf jeder Seite verwenden.',
            ],
            'describe_image' => [
                'question' => 'Wie beschreibe ich ein Bild für Personen, die es nicht sehen können?',
                'answer' => 'Öffnen Sie das Bild und tragen Sie im Feld für den Alternativtext eine kurze Beschreibung dessen ein, was es zeigt. Markieren Sie es als dekorativ, wenn es der Seite keinen Inhalt hinzufügt.',
            ],
            'find_usage' => [
                'question' => 'Wie sehe ich, wo eine Datei verwendet wird?',
                'answer' => 'Öffnen Sie die Datei. Die Verwendungsliste zeigt alle Seiten und Layouts, die sie verwenden, sodass Sie dies vor einer Änderung prüfen können.',
            ],
            'delete_used_file' => [
                'question' => 'Kann ich eine Datei löschen, die von Seiten verwendet wird?',
                'answer' => 'Prüfen Sie zuerst die Verwendungsliste. Wenn Sie eine Datei entfernen, die Seiten noch verwenden, zeigen diese Seiten eine Lücke, bis Sie eine andere Datei auswählen.',
            ],
        ],
    ],
    'sites' => [
        'title' => 'Websites',
        'summary' => 'Verwalten Sie die hier verfügbaren Websites. Die Einstellungen einer Website wirken sich auf ihre Seiten und Adressen aus.',
        'next' => 'Wählen Sie eine Website aus, um ihre Einstellungen zu prüfen.',
    ],
    'layouts' => [
        'title' => 'Layouts',
        'summary' => 'Verwalten Sie die Anordnungen, mit denen Seiten dargestellt werden. Änderungen können alle Seiten betreffen, die ein Layout verwenden.',
        'next' => 'Wählen Sie ein Layout aus, um es zu prüfen.',
    ],
    'themes' => [
        'title' => 'Themes',
        'summary' => 'Verwalten Sie das Erscheinungsbild Ihrer Websites. Änderungen an einem Theme können viele Seiten betreffen.',
        'next' => 'Wählen Sie ein Theme aus, um seine Einstellungen zu prüfen.',
    ],
    'blueprints' => [
        'title' => 'Blueprints',
        'summary' => 'Verwalten Sie die Vorlagen, die Inhaltsfelder festlegen. Änderungen können das Bearbeitungsformular betreffen.',
        'next' => 'Wählen Sie einen Blueprint aus, um seine Felder zu prüfen.',
    ],
    'users' => [
        'title' => 'Benutzer',
        'summary' => 'Verwalten Sie, wer sich anmelden kann. Änderungen am Zugriff wirken sich darauf aus, was eine Person tun kann.',
        'next' => 'Wählen Sie einen Benutzer aus, um dessen Zugriff zu prüfen.',
        'answers' => [
            'invite' => [
                'question' => 'Wie gebe ich jemandem Zugriff?',
                'answer' => 'Wählen Sie „Jemanden einladen“, geben Sie Name und E-Mail-Adresse ein und legen Sie fest, was die Person tun darf. Wir senden ihr per E-Mail einen Link, über den sie ihr eigenes Passwort festlegen kann.',
            ],
            'invitation_missing' => [
                'question' => 'Die Einladung ist nicht angekommen. Was kann ich tun?',
                'answer' => 'Bitten Sie die Person, ihren Spam-Ordner zu prüfen, und wählen Sie dann „Einladung erneut senden“. Der frühere Link funktioniert dann nicht mehr.',
            ],
            'change_role' => [
                'question' => 'Wie ändere ich, was jemand tun darf?',
                'answer' => 'Wählen Sie neben der Person „Benutzer bearbeiten“ und ändern Sie ihre Rolle. Die Änderung gilt, sobald die Person das nächste Mal einen Bildschirm öffnet.',
            ],
            'remove_access' => [
                'question' => 'Wie verhindere ich, dass sich jemand anmeldet?',
                'answer' => 'Wählen Sie die Person in der Liste aus und löschen Sie sie. Sie kann sich dann nicht mehr anmelden, und die von ihr geänderten Seiten bleiben unverändert.',
            ],
        ],
    ],
    'roles' => [
        'title' => 'Rollen',
        'summary' => 'Verwalten Sie Gruppen von Berechtigungen. Änderungen an einer Rolle wirken sich auf die Personen aus, denen sie zugewiesen ist.',
        'next' => 'Wählen Sie eine Rolle aus, um ihre Berechtigungen zu prüfen.',
    ],
    'settings' => [
        'title' => 'Einstellungen',
        'summary' => 'Prüfen Sie die Einstellungen für den Admin-Bereich und die Website. Einige Änderungen betreffen alle, die sie nutzen.',
        'next' => 'Öffnen Sie einen Einstellungsbereich und prüfen Sie ihn, bevor Sie speichern.',
        'answers' => [
            'what_changes' => [
                'question' => 'Was kann ich hier ändern?',
                'answer' => 'Einstellungen, die für den gesamten Admin-Bereich oder die gesamte Website gelten, etwa der Name der Website, Sprachen und E-Mail-Angaben.',
            ],
            'visitor_impact' => [
                'question' => 'Wirkt sich eine Änderung auf Besucherinnen und Besucher aus?',
                'answer' => 'Einige Einstellungen ändern sofort, was Besucherinnen und Besucher sehen. Lesen Sie die Beschreibung unter jeder Einstellung, bevor Sie speichern.',
            ],
            'undo_change' => [
                'question' => 'Wie mache ich eine Änderung an den Einstellungen rückgängig?',
                'answer' => 'Setzen Sie den Wert auf den früheren Stand zurück und speichern Sie. Notieren Sie sich den alten Wert, bevor Sie etwas Wichtiges ändern.',
            ],
            'hidden_settings' => [
                'question' => 'Warum sehe ich einige Einstellungen nicht?',
                'answer' => 'Ihre Rolle bestimmt, welche Einstellungen Sie ändern können. Wenden Sie sich an die Inhaberin oder den Inhaber der Website, wenn Sie eine ausgeblendete Einstellung benötigen.',
            ],
        ],
    ],
    'extensions' => [
        'title' => 'Erweiterungen',
        'summary' => 'Verwalten Sie Funktionen, die zu Capell hinzugefügt wurden. Änderungen an einer Erweiterung können sich auf ihre Funktionen und Daten auswirken.',
        'next' => 'Prüfen Sie eine Erweiterung und ihre Details, bevor Sie Änderungen vornehmen.',
    ],
    'redirects' => [
        'title' => 'Weiterleitungen',
        'summary' => 'Leiten Sie alte Adressen auf neue um. Ein falsches Ziel kann dazu führen, dass Besucherinnen und Besucher eine Seite nicht finden.',
        'next' => 'Prüfen Sie die alten und neuen Adressen, bevor Sie speichern.',
    ],
    'sitemap' => [
        'title' => 'Sitemap',
        'summary' => 'Prüfen Sie die Seiten, die für Suchmaschinen aufgeführt sind. Die Liste hilft ihnen, Ihre Website zu entdecken.',
        'next' => 'Prüfen Sie die Website und ihre aufgeführten Seiten.',
    ],
    'site_health' => [
        'title' => 'Website-Zustand',
        'summary' => 'Prüfen Sie Kontrollen, die Ihre Aufmerksamkeit erfordern könnten. Ein ungelöstes Problem kann sich auf Ihre Website auswirken.',
        'next' => 'Öffnen Sie eine Kontrolle, um den nächsten Schritt zu sehen.',
    ],
    'languages' => [
        'title' => 'Sprachen',
        'summary' => 'Verwalten Sie die Sprachen, die Ihren Websites zur Verfügung stehen. Änderungen können übersetzte Inhalte und Adressen betreffen.',
        'next' => 'Wählen Sie eine Sprache aus, um ihre Einstellungen zu prüfen.',
    ],
    'activity' => [
        'title' => 'Aktivität',
        'summary' => 'Prüfen Sie aufgezeichnete Änderungen. So können Sie nachvollziehen, was wann geschehen ist.',
        'next' => 'Suchen Sie einen Aktivitätseintrag, um seine Details zu prüfen.',
    ],
    'recently_deleted' => [
        'title' => 'Kürzlich gelöscht',
        'summary' => 'Prüfen Sie Elemente, die entfernt wurden. Einige Elemente lassen sich möglicherweise wiederherstellen.',
        'next' => 'Wählen Sie ein Element aus und prüfen Sie die verfügbaren Aktionen.',
    ],
    'analytics' => [
        'title' => 'Analysen',
        'summary' => 'Prüfen Sie die verfügbaren Informationen über die Besucherinnen und Besucher Ihrer Website. Die Zahlen hängen von den verfügbaren Daten ab.',
        'next' => 'Wählen Sie den Zeitraum oder die Website aus, die Sie prüfen möchten.',
    ],
    'upgrade' => [
        'title' => 'Upgrade',
        'summary' => 'Prüfen Sie die verfügbaren Upgrade-Informationen. Upgrades können die Funktionsweise Ihrer Website verändern.',
        'next' => 'Lesen Sie die Hinweise, bevor Sie ein Upgrade starten.',
    ],
    'dashboard' => [
        'title' => 'Dashboard',
        'summary' => 'Sehen Sie die Aufgaben und Website-Informationen, die Ihnen zur Verfügung stehen. Einige Elemente erfordern möglicherweise Ihre Aufmerksamkeit.',
        'next' => 'Wählen Sie ein Element aus, um es zu prüfen oder Ihre Arbeit fortzusetzen.',
    ],
];
