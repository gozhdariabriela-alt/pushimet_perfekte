<?php
session_start();

// Kontroll login
if (!isset($_SESSION["user_id"])) {
    header("Location: /pushimet_perfekte/loginRegister.php");
    exit();
}

// Kontroll ID
if (!isset($_POST["id"]) || !is_numeric($_POST["id"])) {
    die("Invalid post ID.");
}

$postId = intval($_POST["id"]);
$userId = intval($_SESSION["user_id"]);

$title = trim($_POST["title"] ?? "");
$location = trim($_POST["location"] ?? "");
$description = trim($_POST["description"] ?? "");

// Validim bazë
if ($title === "" || $location === "") {
    $_SESSION["error_update"] = "Title and Location are required!";
    header("Location: ../editPost.php?id=" . $postId);
    exit();
}

try {
    require_once "dbh.inc.php";

    // Merr foton aktuale të postimit
    $stmt = $pdo->prepare(
        "SELECT photo FROM posts WHERE id = ? AND user_id = ?;"
    );
    $stmt->execute([$postId, $userId]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$post) {
        die("Post not found or no permission.");
    }

    // Mbaj foton ekzistuese si default
    $photoName = $post["photo"];

    // Nëse është ngarkuar foto e re
    if (!empty($_FILES["photo"]["name"])) {
        $newPhotoName = time() . "_" . basename($_FILES["photo"]["name"]);
        $destination = __DIR__ . "/../uploads/" . $newPhotoName;

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $destination)) {

            // Fshi foton e vjetër (nëse ekziston)
            if (!empty($photoName)) {
                $oldPath = __DIR__ . "/../uploads/" . $photoName;
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $photoName = $newPhotoName;

        } else {
            $_SESSION["error_update"] = "Photo upload failed!";
            header("Location: ../editPost.php?id=" . $postId);
            exit();
        }
    }

    // Update post
    $query = "
        UPDATE posts
        SET title = ?, location = ?, description = ?, photo = ?
        WHERE id = ? AND user_id = ?;
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        $title,
        $location,
        $description,
        $photoName,
        $postId,
        $userId
    ]);

    $pdo = null;

    header("Location: ../dashboard.php");
    exit();

} catch (PDOException $e) {
    die("Query failed: " . $e->getMessage());
}
