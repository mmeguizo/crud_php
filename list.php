<?php
// list.php also uses the session because it receives the flash message
// created by index.php after a successful insert.
session_start();

// This include creates the shared PDO database connection.
require_once 'db.php';

// SELECT reads rows; it does not change database data.
// ORDER BY controls the order in which rows are returned.
$stmt = $pdo->query("SELECT * FROM students ORDER BY email DESC");

// fetchAll converts every returned row into an associative array.
// Example: $s['email'] contains the email column for one student.
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Student List</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!--
        index.php stored this message before redirecting here.
        It is rendered only when the session contains a flash message.
    -->
    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="toast <?= htmlspecialchars($_SESSION['flash']['type']) ?>">
            <?= htmlspecialchars($_SESSION['flash']['message']) ?>
        </div>
        <!-- Flash messages should appear once, not on every refresh. -->
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <div class="container table-main-container">
        <div class="page-header">
            <h2>Students 📋</h2>
            <!-- Link to the form page where a new student can be added. -->
            <a href="index.php" class="btn-primary">+ Add Student</a>
        </div>

        <!-- Show a friendly message when the SELECT returned no rows. -->
        <?php if (empty($students)): ?>
            <div class="empty-state">
                <p>No students yet. Start by adding one!</p>
                <a href="index.php" class="btn-primary">Add First Student</a>
            </div>
        <?php else: ?>
            <!-- The table is shown only when at least one student exists. -->
            <div class="table-container">
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $s): ?>
                            <!-- $s is one associative-array row from fetchAll(). -->
                            <tr>
                                <!-- Escape database values before placing them in HTML. -->
                                <td><?= htmlspecialchars($s['first_name'] . ' ' . $s['last_name']) ?></td>
                                <td><?= htmlspecialchars($s['email']) ?></td>
                                <td>
                                    <div class="action-links">
                                        <!-- The id tells edit.php which row to load. -->
                                        <a href="edit.php?id=<?= $s['id'] ?>" onclick="return confirm('Edit this student?')">Edit</a>
                                        <!-- The id tells delete.php which row to remove. -->
                                        <a href="delete.php?id=<?= $s['id'] ?>" class="delete" onclick="return confirm('Delete this student permanently?')">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
<!-- script.js finds every .toast and hides it after three seconds. -->
<script src="script.js"></script>

</html>