<?php

$host    = 'localhost';
$dbname  = 'uni_info_db';
$dbuser  = '';   
$dbpass  = '';     
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // for errors 
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // rows as arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                   // real prepared statements
];

try {
    $dbh = new PDO($dsn, $dbuser, $dbpass, $options);  
} catch (PDOException $e) {
    
    error_log($e->getMessage());
    die('Database connection failed.');
}