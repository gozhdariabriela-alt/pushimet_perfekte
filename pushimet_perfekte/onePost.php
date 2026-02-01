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
$loggedUserId = intval($_SESSION["user_id"]);

try {
    require_once "includes/dbh.inc.php";

    // READ publik: mos e filtro me user_id
    $query = "
        SELECT p.*, u.username
        FROM posts p
        JOIN users u ON p.user_id = u.id
        WHERE p.id = ?;
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$postId]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$post) {
        die("No post found with the given ID.");
    }

    $pdo = null;
} catch (PDOException $e) {
    die("Query failed: " . $e->getMessage());
}

$isOwner = ((int)$post["user_id"] === $loggedUserId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-3">

<div class="d-flex justify-content-between">
    <h2 class="text-primary">Post Details</h2>
    <div>
        <a class="me-2" href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<hr>

<h3><?php echo htmlspecialchars($post["title"]); ?></h3>
<p><b>Location:</b> <?php echo htmlspecialchars($post["location"]); ?></p>
<p><b>Posted by:</b> <?php echo htmlspecialchars($post["username"]); ?></p>

<?php if (!empty($post["photo"])): ?>
    <img src="uploads/<?php echo htmlspecialchars($post["photo"]); ?>" style="max-width:400px;">
<?php endif; ?>

<p class="mt-3"><?php echo nl2br(htmlspecialchars($post["description"] ?? "")); ?></p>

<?php if ($isOwner): ?>
    <div class="mt-3">
        <a class="btn btn-primary me-2" href="editPost.php?id=<?php echo $post["id"]; ?>">Edit</a>
        <a class="btn btn-danger"
           href="includes/deletePost.php?id=<?php echo $post["id"]; ?>"
           onclick="return confirm('Delete this post?');">Delete</a>
    </div>
<?php endif; ?>

</body>
</html>
