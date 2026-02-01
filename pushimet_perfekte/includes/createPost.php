<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: /pushimet_perfekte/loginRegister.php");
    exit();
}

$title = trim($_POST["title"] ?? "");
$location = trim($_POST["location"] ?? "");
$description = trim($_POST["description"] ?? "");
$userId = intval($_SESSION["user_id"]);

if ($title === "" || $location === "") {
    $_SESSION["error_post"] = "Title and location are required!";
    header("Location: ../newPost.php");
    exit();
}

$photoName = null;

// Upload foto (opsionale)
if (!empty($_FILES["photo"]["name"])) {
    $photoName = time() . "_" . basename($_FILES["photo"]["name"]);
    $dest = __DIR__ . "/../uploads/" . $photoName;

    if (!move_uploaded_file($_FILES["photo"]["tmp_name"], $dest)) {
        $_SESSION["error_post"] = "Photo upload failed!";
        header("Location: ../newPost.php");
        exit();
    }
}

try {
    require_once "dbh.inc.php";

    $query = "INSERT INTO posts (user_id, title, location, description, photo) VALUES (?, ?, ?, ?, ?);";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$userId, $title, $location, $description, $photoName]);

    $pdo = null;

    header("Location: ../dashboard.php");
    exit();

} catch (PDOException $e) {
    die("Query failed: " . $e->getMessage());
}
