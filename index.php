<?php
require "config.php";
checkLogin();

$stmt = $pdo->query("SELECT * FROM students ORDER BY id ASC");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        table { border-collapse: collapse; width: 95%; }
        th, td { border: 1px solid #333; padding: 8px; text-align: center; }
        a.button { margin: 3px; padding: 5px 10px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; }
        a.edit { background: #f39c12; }
        a.delete { background: #e74c3c; }
    </style>
</head>
<body>
    <h1>Student List</h1>
    <p>
        <a class="button" href="home.php">Home</a> 
        <a class="button" href="create_student.php">Add New Student</a>
        <a class="button" href="logout.php" style="background:#e74c3c;">Logout</a>
    </p>
    <table>
        <tr>
            <th>ID</th><th>ID Number</th><th>Name</th><th>Age</th><th>Course</th><th>Email</th><th>Actions</th>
        </tr>
        <?php if ($students): ?>
            <?php foreach ($students as $s): ?>
            <tr>
                <td><?= $s['id'] ?></td>
                <td><?= htmlspecialchars($s['id_number']) ?></td>
                <td><?= htmlspecialchars($s['name']) ?></td>
                <td><?= htmlspecialchars($s['age']) ?></td>
                <td><?= htmlspecialchars($s['course']) ?></td>
                <td><?= htmlspecialchars($s['email']) ?></td>
                <td>
                    <a class="button edit" href="edit_student.php?id=<?= $s['id'] ?>">Edit</a>
                    <a class="button delete" href="delete_student.php?id=<?= $s['id'] ?>" onclick="return confirm('Delete student?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="7">No students found.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>
