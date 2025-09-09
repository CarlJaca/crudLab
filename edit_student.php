<?php
require "config.php";
checkLogin();

$id = $_GET['id'] ?? null;
if (!$id) die("Invalid ID");

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$s = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$s) die("Student not found");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        form { width: 350px; }
        label { display: block; margin-top: 10px; }
        input { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 15px; padding: 10px; background: #f39c12; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #d68910; }
    </style>
</head>
<body>
    <h1>Edit Student</h1>
    <form method="POST" action="update_student.php">
        <input type="hidden" name="id" value="<?= $s['id'] ?>">
        
        <label>ID Number</label>
        <input type="text" name="id_number" value="<?= htmlspecialchars($s['id_number']) ?>" required>
        
        <label>Full Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($s['name']) ?>" required>
        
        <label>Age</label>
        <input type="number" name="age" value="<?= htmlspecialchars($s['age']) ?>" required>
        
        <label>Course</label>
        <input type="text" name="course" value="<?= htmlspecialchars($s['course']) ?>" required>
        
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($s['email']) ?>" required>
        
        <button type="submit">Update Student</button>
    </form>
    <p><a href="index.php">Back to List</a></p>
</body>
</html>
