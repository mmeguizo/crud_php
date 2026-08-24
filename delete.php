
<?php
// This page is an action endpoint: it performs the delete and redirects.
// It does not need to render its own HTML page.
require_once 'db.php';

// list.php creates this link with the selected student's id.
$id = $_GET['id'] ?? null;
if (!$id) {
    die("No ID provided.");
}

// The placeholder protects the SQL instruction while execute() supplies
// the user-selected id as a value.
$stmt =  $pdo->prepare("DELETE FROM students WHERE id = ?");
$stmt->execute([$id]);

// After the action is complete, show the updated list.
header("Location: list.php");
exit();

?>