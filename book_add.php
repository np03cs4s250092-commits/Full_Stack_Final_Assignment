<?php
require "auth_check.php";
require "db.php";
include "header.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare(
        "INSERT INTO books (title, author, year) VALUES (?, ?, ?)"
    );
    $stmt->execute([
        $_POST["title"],
        $_POST["author"],
        $_POST["year"]
    ]);
    header("Location: index.php");
}
?>

<div class="card">
<form method="post">
    <h2>Add Book</h2>
    <input type="text" name="title" placeholder="Book Title" required>
    <input type="text" name="author" placeholder="Author" required>
    <input type="number" name="year" placeholder="Year" required>
    <button type="submit">Save Book</button>
</form>
</div>

<?php include "../includes/footer.php"; ?>
