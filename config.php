<?php

/**
 * Database settings.
 * Local: defaults below. Railway: link a MySQL service — Railway injects MYSQLHOST, MYSQLPORT,
 * MYSQLDATABASE, MYSQLUSER, MYSQLPASSWORD (see https://docs.railway.com/guides/mysql).
 * You can override with DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD instead.
 */
$dbHost = getenv('MYSQLHOST') ?: getenv('DB_HOST') ?: '127.0.0.1';
$dbPort = (int) (getenv('MYSQLPORT') ?: getenv('DB_PORT') ?: 3306);
$dbName = getenv('MYSQLDATABASE') ?: getenv('DB_DATABASE') ?: 'myapp';
$dbUser = getenv('MYSQLUSER') ?: getenv('DB_USERNAME') ?: 'root';
$dbPass = getenv('MYSQLPASSWORD');
if ($dbPass === false) {
  $dbPass = getenv('DB_PASSWORD');
}
if ($dbPass === false) {
  $dbPass = 'Mysql#123';
}

return [
  'database' => [
    'host' => $dbHost,
    'port' => $dbPort,
    'dbname' => $dbName,
    'charset' => 'utf8mb4',
    'username' => $dbUser,
    'password' => $dbPass,
  ],
];
