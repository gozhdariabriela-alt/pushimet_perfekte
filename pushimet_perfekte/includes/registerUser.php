<?php
session_start();

$fullname = trim($_POST["fullname"] ?? "");
$username = trim($_POST["username"] ?? "");
$email    = trim($_POST["email"] ?? "");
$password = trim($_POST["password"] ?? "");

if ($fullname === "" || $username === "" || $email === "" || $password === "") {
    $_SESSION["error_register"] = "All fields are required!";
    header("Location: ../loginRegister.php");
    exit();
}

try {
    require_once "dbh.inc.php";

    $query = "INSERT INTO users (fullname, username, email, password) VALUES (?, ?, ?, ?);";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$fullname, $username, $email, $password]);

    $pdo = null;

    header("Location: ../loginRegister.php");
    exit();

} catch (PDOException $e) {
    $_SESSION["error_register"] = "Register failed (email may already exist).";
    header("Location: ../loginRegister.php");
    exit();
}
