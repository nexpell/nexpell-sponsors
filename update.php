<?php

if (!function_exists('safe_query')) {
    die('Access denied');
}

global $modulname, $version, $plugin;

$modulname = 'sponsors';
$version = isset($plugin['version']) ? (string)$plugin['version'] : ($version ?? '0.0.0');

if (!function_exists('sponsors_update_table_exists')) {
    function sponsors_update_table_exists(string $table): bool
    {
        $tableEsc = escape($table);
        $result = safe_query("SHOW TABLES LIKE '{$tableEsc}'");
        return $result instanceof mysqli_result && $result->num_rows > 0;
    }
}

if (sponsors_update_table_exists('plugins_sponsors')) {
    safe_query("ALTER TABLE plugins_sponsors MODIFY level enum('Platin Sponsor','Gold Sponsor','Silber Sponsor','Bronze Sponsor','Partner','Unterstuetzer','Unterstützer') DEFAULT 'Unterstützer'");
    safe_query("UPDATE plugins_sponsors SET level = 'Unterstützer' WHERE level = 'Unterstuetzer'");
    safe_query("ALTER TABLE plugins_sponsors MODIFY level enum('Platin Sponsor','Gold Sponsor','Silber Sponsor','Bronze Sponsor','Partner','Unterstützer') DEFAULT 'Unterstützer'");
}

require __DIR__ . '/install.php';
