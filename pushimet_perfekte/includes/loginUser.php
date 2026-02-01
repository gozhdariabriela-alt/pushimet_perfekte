<?php
session_start();

$email    = trim($_POST["email"] ?? "");
$password = trim($_POST["password"] ?? "");

if ($email === "" || $password === "") {
    $_SESSION["error_login"] = "Email and password are required!";
    header("Location: ../loginRegister.php");
    exit();
}

try {
    require_once "dbh.inc.php";

    $query = "SELECT * FROM users WHERE email = ? AND password = ?;";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$email, $password]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $_SESSION["error_login"] = "Wrong email or password!";
        header("Location: ../loginRegister.php");
        exit();
    }

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];

    $pdo = null;

    header("Location: ../dashboard.php");
    exit();

} catch (PDOException $e) {
    die("Query failed: " . $e->getMessage());
}
