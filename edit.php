<?php
// This page receives the student id in the URL, for example edit.php?id=3.
require_once 'db.php';

// ?? means: use the value on the left unless it is missing, then use null.
$id = $_GET['id'] ?? null;
if (!$id) {
    die("No ID provided.");
}

// First load the existing row so the form can show its current values.
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$student) {
    die("Student not found.");
}

// The first visit is GET and displays the form. Submitting the form is POST
// and updates the row identified by $id.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE students SET first_name=?, last_name=?, email=? WHERE id=?");
    $stmt->execute([$_POST['first_name'], $_POST['last_name'], $_POST['email'], $id]);

    // Return to the list after saving so the user sees the updated table.
    header("Location: list.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Student</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <!-- The id remains in the URL when the user goes back to the list. -->
        <a href="list.php" class="btn-primary">← Back</a>
        <br><br>
        <h2>Edit Student ✏️</h2>

        <!-- POST sends the edited values back to this same edit.php URL. -->
        <form method="POST">
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" value="<?= htmlspecialchars($student['first_name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" value="<?= htmlspecialchars($student['last_name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
            </div>
            <button type="submit">Save Changes</button>
        </form>
    </div>
</body>
<script src="script.js"></script>

</html>