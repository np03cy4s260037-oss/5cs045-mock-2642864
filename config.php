<?php
if (PHP_SAPI === 'cli-server') {
    $host = '127.0.0.1;port=3307';
} else {
    $host = 'localhost';
}
$db = 'np03cy4s260037';
$user = 'np03cy4s260037';
$pass = 'fwtzYAmgQ4oZUA';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
