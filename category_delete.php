<?php
require "auth_check.php";
require "db.php";
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

require "db.php";
require "functions.php";
include "header.php";

$stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
$stmt->execute([$_GET["id"]]);

header("Location: categories.php");
