<?php

if (!function_exists('safe_query')) {
    die('Access denied');
}

global $plugin;

PluginInstallerHelper::install([

    'modulname'  => 'sponsors',
    'name'       => 'Sponsors',
    'version'    => (string)($plugin['version'] ?? '0.0.0'),
    'author'     => 'T-Seven',
    'website'    => 'https://www.nexpell.de',
    'path'       => 'includes/plugins/sponsors/',

    'admin_file' => 'admin_sponsors',
    'index_link' => 'sponsors',
    'sidebar'    => 'deactivated',

    'languages' => [
        'plugin_info_sponsors' => [
            'de' => 'Mit diesem Plugin könnt ihr eure Sponsoren anzeigen lassen.',
            'en' => 'With this plugin you can display your sponsors.',
            'it' => 'Con questo plugin puoi visualizzare i tuoi sponsor.'
        ],
        'sponsors_headline' => [
            'de' => 'Unsere Sponsoren & Partner',
            'en' => 'Our Sponsors & Partners',
            'it' => 'I nostri sponsor e partner'
        ],
        'sponsors_intro' => [
            'de' => 'Unsere Sponsoren und Partner unterstützen nexpell als modernes, modulares Content-Management-System für Clans, Vereine und Projekte. Sie tragen dazu bei, dass wir kontinuierlich neue Features entwickeln und die Software frei und offen für alle bereitstellen können. Vielen Dank für eure wertvolle Unterstützung!',
            'en' => 'Our sponsors and partners support nexpell as a modern, modular content management system for clans, clubs, and projects. They help us continuously develop new features and keep the software free and open for everyone. Thank you for your valuable support!',
            'it' => 'I nostri sponsor e partner supportano nexpell come sistema di gestione dei contenuti moderno e modulare per clan, associazioni e progetti. Ci aiutano a sviluppare continuamente nuove funzionalità e a mantenere il software libero e aperto a tutti. Grazie per il vostro prezioso supporto!'
        ]
    ],

    'permissions' => [
        'sponsors'
    ],

    'admin_navigation' => [
        [
            'url'   => 'admincenter.php?site=admin_sponsors',
            'catID' => 13,
            'sort'  => 1,
            'labels' => [
                'de' => 'Sponsoren',
                'en' => 'Sponsors',
                'it' => 'Sponsor'
            ]
        ]
    ],

    'website_navigation' => [
        [
            'url'        => 'index.php?site=sponsors',
            'mnavID'     => 5,
            'sort'       => 1,
            'indropdown' => 1,
            'labels' => [
                'de' => 'Sponsoren',
                'en' => 'Sponsors',
                'it' => 'Sponsor'
            ]
        ]
    ]

]);

safe_query("CREATE TABLE IF NOT EXISTS plugins_sponsors (
  id INT(11) NOT NULL AUTO_INCREMENT,
  name varchar(255) NOT NULL,
  slug varchar(255) DEFAULT NULL,
  logo varchar(255) DEFAULT NULL,
  level enum('Platin Sponsor','Gold Sponsor','Silber Sponsor','Bronze Sponsor','Partner','Unterstützer') DEFAULT 'Unterstützer',
  description text DEFAULT NULL,
  updated_at timestamp NOT NULL DEFAULT current_timestamp(),
  userID int(11) NOT NULL,
  sort_order int(11) DEFAULT 0,
  is_active tinyint(1) DEFAULT 1,
  PRIMARY KEY (id)
) DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci");

safe_query("INSERT IGNORE INTO plugins_sponsors (id, name, slug, logo, level, description, updated_at, userID, sort_order, is_active) VALUES
(1, 'Firma A', 'https://www.nexpell.de', '1.png', 'Platin Sponsor', NULL, '2025-06-01 13:46:22', 1, 1, 1),
(2, 'Firma B', 'https://www.nexpell.de', '2.png', 'Gold Sponsor', NULL, '2025-06-01 13:46:22', 1, 2, 1),
(3, 'Firma C', 'https://www.nexpell.de', '3.png', 'Silber Sponsor', NULL, '2025-06-01 13:46:22', 1, 3, 1),
(4, 'Firma D', 'https://www.nexpell.de', '4.png', 'Bronze Sponsor', NULL, '2025-06-01 13:46:22', 1, 4, 1),
(5, 'Firma E', 'https://www.nexpell.de', '5.png', 'Partner', NULL, '2025-06-01 13:46:22', 1, 5, 1),
(6, 'Firma F', 'https://www.nexpell.de', '6.png', 'Unterstützer', NULL, '2025-06-01 13:46:22', 1, 6, 1)");

safe_query("CREATE TABLE IF NOT EXISTS plugins_sponsors_settings (
  sponsorssetID INT(11) NOT NULL AUTO_INCREMENT,
  sponsors INT(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (sponsorssetID)
) DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci");

safe_query("INSERT IGNORE INTO plugins_sponsors_settings (sponsorssetID, sponsors) VALUES (1, 5)");
