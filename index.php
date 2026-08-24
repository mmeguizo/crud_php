<?php
// Sessions let PHP remember small pieces of data between requests.
// This must run before any HTML is sent to the browser.
session_start();

// require_once loads db.php only once and gives this page the $pdo connection.
require_once 'db.php';

// A normal page request is GET. A submitted form sends POST.
// We only insert a student when this request contains POST data.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // name="..." in the HTML form determines these keys in $_POST.
    // The browser sends form values as strings, so we read them here.
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $email =  $_POST['email'];

    try {
        // A prepared statement separates SQL instructions from user values.
        // The ? characters are placeholders that are filled safely by execute().
        $sql = "INSERT INTO students (first_name, last_name, email) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        // Values are matched to the placeholders from left to right.
        $stmt->execute([$firstName, $lastName, $email]);

        // This is a flash message: it is stored for one redirect only.
        // list.php reads it, displays it, and then removes it from the session.
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Student added successfully! 🎉'];

        // Tell the browser to make a new request for list.php.
        // This prevents duplicate inserts if the user refreshes the list page.
        header("Location: list.php");
        exit();
    } catch (PDOException $e) {
        // The database can reject the insert, for example when an email
        // must be unique. Store an error for the form page to display.
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Error: ' . $e->getMessage()];

        // Always stop execution after a redirect header.
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Student Roster</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Display an error flash message after a failed form submission. -->
    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="toast <?= htmlspecialchars($_SESSION['flash']['type']) ?>">
            <?= htmlspecialchars($_SESSION['flash']['message']) ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <div class="container">
        <h2>Add New Student 📝</h2>

        <!--
            The form sends its values back to this same URL using POST.
            When the button is clicked, PHP enters the POST block above.
        -->
        <form method="POST" action="">
            <div class="form-group">
                <label for="first_name">First Name</label>
                <input type="text" id="first_name" name="first_name" placeholder="First Name" required>
            </div>
            <div class="form-group">
                <label for="last_name">Last Name</label>
                <input type="text" id="last_name" name="last_name" placeholder="Last Name" required>
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Email Address" required>
            </div>
            <button type="submit">Add Student</button>
        </form>
        <!-- This link makes a separate GET request for the student list. -->
        <div style="margin-top: 24px; text-align: center;">
            <a href="list.php" class="btn-primary">View All Students →</a>
        </div>
    </div>
</body>

</html>
<!-- JavaScript runs after the page HTML and controls toast behavior. -->
<script src="script.js"></script>