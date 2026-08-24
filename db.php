<?php
// This file is included by the other PHP pages that need database access.
// Its main job is to create one PDO connection and store it in $pdo.

// Database connection settings.
// In a real application, keep passwords in environment variables instead
// of committing them directly into a source-code file.
$host = 'localhost';
$dbname = 'crud_app';
$username = 'root';
$password = 'root'; // Put your MySQL 8.4 password here if you have one

try {
    // PDO is PHP's database access class. The connection string tells PDO
    // which database server, database name, and driver to use.
    $pdo =  new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    // Without this setting, database errors may be difficult to detect.
    // With exceptions enabled, the calling file can handle failures in catch.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // This HTML is printed wherever db.php is required.
    // The browser displays it as a toast, and script.js later hides it.
    echo "<div id='db-toast' class='toast success'>Connected successfully! 🚀</div>";
} catch (PDOException $e) {
    // PDOException is thrown when the connection cannot be created.
    // This message is useful while learning, but production sites should
    // log the technical error instead of showing database details publicly.
    echo "Connection failed: " . $e->getMessage();
}
