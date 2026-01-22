<?php
require "../config/db.php";
require "../includes/functions.php";
include "../includes/header.php";

$id = $_GET["id"];

$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $update = $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
    $update->execute([$_POST["name"], $id]);
    header("Location: categories.php");
}
?>

<div class="card">
<h2>Edit Category</h2>

<form method="post">
    <input type="text" name="name"
           value="<?= escape($category['name']) ?>" required>
    <button type="submit">Update Category</button>
</form>
</div>

<?php include "../includes/footer.php"; ?>
