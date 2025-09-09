<?php
require "config.php";

// Protect page: only logged-in users can access
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <style>
        body { font-family: Arial; margin: 40px; background: #f4f6f8; }
        form { width: 350px; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2); }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; }
        button { margin-top: 15px; padding: 10px; width: 100%; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { background: #2980b9; }
        .nav { margin-bottom: 20px; }
        .nav a { text-decoration: none; margin-right: 10px; color: #3498db; font-weight: bold; }
        .nav a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="nav">
        <a href="index.php">Student List</a>
        <a href="home.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>

    <h1>Add Student</h1>

    <form method="POST" action="store_student.php">
        <label>ID Number</label>
        <input type="text" name="id_number" required>
        
        <label>Full Name</label>
        <input type="text" name="name" required>
        
        <label>Age</label>
        <input type="number" name="age" required>
        
        <label>Email</label>
        <input type="email" name="email" required>
        
        <label>Course</label>
        <input type="text" name="course" required>
        
        <button type="submit">Save Student</button>
    </form>
</body>
</html>
