<?php
require "db.php";
require "functions.php";

$sql = "
SELECT books.*, authors.name AS author, categories.name AS category
FROM books
JOIN authors ON books.author_id = authors.id
JOIN categories ON books.category_id = categories.id
WHERE books.title LIKE ?
";

$params = ["%".$_GET['title']."%"];

if (!empty($_GET['category'])) {
    $sql .= " AND category_id = ?";
    $params[] = $_GET['category'];
}

if (!empty($_GET['year'])) {
    $sql .= " AND year = ?";
    $params[] = $_GET['year'];
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

foreach ($stmt as $b) {
    echo "<tr>
        <td>".escape($b['title'])."</td>
        <td>".escape($b['author'])."</td>
        <td>".escape($b['category'])."</td>
        <td>".escape($b['year'])."</td>
        <td>
            <a href='book_delete.php?id={$b['id']}'>Delete</a>
        </td>
    </tr>";
}
