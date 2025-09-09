<?php
require "config.php";
checkLogin();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("UPDATE students SET id_number=?, name=?, age=?, course=?, email=? WHERE id=?");
    $stmt->execute([$_POST['id_number'], $_POST['name'], $_POST['age'], $_POST['course'], $_POST['email'], $_POST['id']]);
}
header("Location: index.php");
exit();
