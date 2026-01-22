<?php
require "auth_check.php";
require "db.php";
require "functions.php";
include "header.php";
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>

<div class="card">
<h2>Categories</h2>

<form method="post" action="category_add.php">
    <input type="text" name="name" placeholder="New category name" required>
    <button type="submit">Add Category</button>
</form>
</div>

<div class="card">
<table>
<tr>
    <th>Category</th>
    <th>Actions</th>
</tr>

<?php foreach ($categories as $cat): ?>
<tr>
    <td><?= escape($cat['name']) ?></td>
    <td>
        <a href="category_edit.php?id=<?= $cat['id'] ?>">Edit</a>
        <a href="category_delete.php?id=<?= $cat['id'] ?>"
           onclick="return confirm('Delete category?')"
           class="danger">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
</div>

<?php include "../includes/footer.php"; ?>
