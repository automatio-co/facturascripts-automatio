<?php
// The settings FacturaScripts' setup would write, for a test database on this machine.
foreach ([
    'FS_COOKIES_EXPIRE' => 31536000, 'FS_ROUTE' => '', 'FS_DB_TYPE' => 'mysql', 'FS_DB_HOST' => '127.0.0.1', 'FS_DB_PORT' => 3306,
    'FS_DB_NAME' => 'facturas', 'FS_DB_USER' => 'root', 'FS_DB_PASS' => 'root', 'FS_DB_FOREIGN_KEYS' => true, 'FS_DB_TYPE_CHECK' => true,
    'FS_APP_KEY' => 'only-for-the-test-only-for-the-test-only-for-the-test', 'FS_MYSQL_CHARSET' => 'utf8mb4', 'FS_MYSQL_COLLATE' => 'utf8mb4_unicode_520_ci',
    'FS_LANG' => 'es_ES', 'FS_TIMEZONE' => 'Europe/Madrid', 'FS_HIDDEN_PLUGINS' => '', 'FS_DEBUG' => true,
    'FS_DISABLE_ADD_PLUGINS' => false, 'FS_DISABLE_RM_PLUGINS' => false,
    'FS_INITIAL_USER' => 'admin', 'FS_INITIAL_PASS' => 'Automatio-demo-1',
] as $name => $value) {
    define($name, $value);
}
