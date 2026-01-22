<?php

require "auth_check.php";
require "db.php";
require "functions.php";
include "header.php";
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>

<div class="card">
<input id="title" placeholder="Search title">
<select id="category">
<option value="">All Genres</option>
<?php foreach ($categories as $c): ?>
<option value="<?= $c['id'] ?>"><?= escape($c['name']) ?></option>
<?php endforeach; ?>
</select>
<input id="year" placeholder="Year">
</div>

<div class="card">
<table>
<thead>
<tr>
<th>Title</th><th>Author</th><th>Genre</th><th>Year</th><th>Actions</th>
</tr>
</thead>
<tbody id="result"></tbody>
</table>
</div>

<script>searchBooks();</script>

<?php include "footer.php"; ?>
