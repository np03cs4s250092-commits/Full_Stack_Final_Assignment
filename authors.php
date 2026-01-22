<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

require "db.php";
require "functions.php";
include "header.php";



$authors = $pdo->query("SELECT * FROM authors")->fetchAll();
?>

<div class="card">
<form method="post" action="author_add.php">
<input name="name" placeholder="Author name" required>
<button>Add Author</button>
</form>
</div>

<div class="card">
<ul>
<?php foreach ($authors as $a): ?>
<li>
<?= escape($a['name']) ?>
<a href="author_delete.php?id=<?= $a['id'] ?>">Delete</a>
</li>
<?php endforeach; ?>
</ul>
</div>

<?php include "../includes/footer.php"; ?>
