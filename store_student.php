<?php
require "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_number = $_POST["id_number"];
    $name = $_POST["name"];
    $age = $_POST["age"];
    $email = $_POST["email"];
    $course = $_POST["course"];

    $stmt = $pdo->prepare("INSERT INTO students (id_number, name, age, email, course) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$id_number, $name, $age, $email, $course]);

    header("Location: index.php");
    exit();
}
