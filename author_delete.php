<?php
require "auth_check.php";
require "db.php";

if (!isset($_GET["id"])) {
    header("Location: authors.php");
    exit;
}

$id = $_GET["id"];

$stmt = $pdo->prepare("DELETE FROM authors WHERE id = ?");
$stmt->execute([$id]);

header("Location: authors.php");
exit;
