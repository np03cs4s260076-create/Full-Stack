<?php
if (PHP_SAPI === 'cli-server') {
    // php -S on your computer: through the SSH tunnel
    $host = '127.0.0.1;port=3307';
} else {
    // on the college server
    $host = 'localhost';
}

$db = 'np03cs4s260076';      
$user = 'np03cs4s260076';     
$pass = 'i5guodtVcocVEV';  

$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";