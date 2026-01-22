<?php
require "auth_check.php";
require "db.php";

$id = $_GET["id"];

$stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
