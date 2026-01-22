<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=library_db;charset=UTF8",
    "root",
    "",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
