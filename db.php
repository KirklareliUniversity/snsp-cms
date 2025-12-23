<?php
require 'Medoo.php';
use Medoo\Medoo;

session_start();

// TÜRKİYE SAAT AYARI (Bunu ekledik)
date_default_timezone_set('Europe/Istanbul');

$database = new Medoo([
    'type' => 'sqlite',
    'database' => 'school_news.db'
]);

$database->create("news", [
    "id" => ["INTEGER", "PRIMARY KEY", "AUTOINCREMENT"],
    "title" => ["TEXT"],
    "image" => ["TEXT"],
    "content" => ["TEXT"],
    "date" => ["DATETIME", "DEFAULT CURRENT_TIMESTAMP"]
]);

$database->create("users", [
    "id" => ["INTEGER", "PRIMARY KEY", "AUTOINCREMENT"],
    "username" => ["TEXT"],
    "password" => ["TEXT"],
    "role" => ["TEXT"]
]);

if (!$database->has("users", ["username" => "admin"])) {
    $database->insert("users", ["username" => "admin", "password" => "1234", "role" => "admin"]);
}
?>