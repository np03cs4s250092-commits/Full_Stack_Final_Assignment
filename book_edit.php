<?php
rsession_start();

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

require "db.php";
require "functions.php";
include "header.php";
$id = $_GET["id"];

$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare(
        "UPDATE books SET title=?, author=?, year=? WHERE id=?"
    );
    $stmt->execute([
        $_POST["title"],
        $_POST["author"],
        $_POST["year"],
        $id
    ]);
    header("Location: index.php");
}
?>

<div class="card">
<form method="post">
    <h2>Edit Book</h2>
    <input type="text" name="title" value="<?= escape($book['title']) ?>">
    <input type="text" name="author" value="<?= escape($book['author']) ?>">
    <input type="number" name="year" value="<?= escape($book['year']) ?>">
    <button type="submit">Update Book</button>
</form>
</div>

<?php include "../includes/footer.php"; ?>
