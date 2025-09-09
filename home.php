<?php
require "config.php";
checkLogin();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home - Student CRUD</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        a { padding: 10px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; }
        a:hover { background: #2980b9; }
    </style>
</head>
<body>
    <h1>Welcome, <?= $_SESSION['username'] ?>!</h1>
    <p>
        <a href="index.php">View Students</a>
        <a href="create_student.php">Add Student</a>
        <a href="logout.php" style="background:#e74c3c;">Logout</a>
    </p>
</body>
</html>
