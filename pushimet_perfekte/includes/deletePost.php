<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: /pushimet_perfekte/loginRegister.php");
    exit();
}

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Invalid post ID.");
}

$postId = intval($_GET["id"]);
$userId = intval($_SESSION["user_id"]);

try {
    require_once "dbh.inc.php";

    // gjej foton
    $stmt = $pdo->prepare("SELECT photo FROM posts WHERE id = ? AND user_id = ?;");
    $stmt->execute([$postId, $userId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        die("No post found or no permission.");
    }

    // fshi file-in e fotos
    if (!empty($row["photo"])) {
        $path = __DIR__ . "/../uploads/" . $row["photo"];
        if (file_exists($path)) unlink($path);
    }

    // fshi postimin
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?;");
    $stmt->execute([$postId, $userId]);

    $pdo = null;

    header("Location: ../dashboard.php");
    exit();

} catch (PDOException $e) {
    die("Query failed: " . $e->getMessage());
}
