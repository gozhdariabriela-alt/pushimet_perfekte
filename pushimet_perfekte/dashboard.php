<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: /pushimet_perfekte/loginRegister.php");
    exit();
}

$loggedUserId = intval($_SESSION["user_id"]);

try {
    require_once "includes/dbh.inc.php";

    // READ publik: të gjitha postimet + username i autorit
    $query = "
        SELECT p.*, u.username
        FROM posts p
        JOIN users u ON p.user_id = u.id
        ORDER BY p.id DESC;
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $pdo = null;
} catch (PDOException $e) {
    die("Query failed: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-3">

<div class="d-flex justify-content-between align-items-center">
    <h2 class="text-primary">Pushimet Perfekte</h2>
    <div>
        <span class="me-3">Hi, <?php echo htmlspecialchars($_SESSION["username"]); ?></span>
        <a class="me-2" href="newPost.php">+ New Post</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<hr>

<?php if (!$posts): ?>
    <p>No posts yet.</p>
<?php endif; ?>

<div class="row">
<?php foreach ($posts as $p): ?>
    <div class="col-md-4 mb-3">
        <div class="card p-2">

            <h5>
                <a href="onePost.php?id=<?php echo $p["id"]; ?>">
                    <?php echo htmlspecialchars($p["title"]); ?>
                </a>
            </h5>

            <p class="mb-1"><b>Location:</b> <?php echo htmlspecialchars($p["location"]); ?></p>
            <p class="mb-2"><b>Posted by:</b> <?php echo htmlspecialchars($p["username"]); ?></p>

            <?php if (!empty($p["photo"])): ?>
                <img src="uploads/<?php echo htmlspecialchars($p["photo"]); ?>" style="max-width:100%; height:auto;">
            <?php endif; ?>

            <div class="mt-2">
                <a href="onePost.php?id=<?php echo $p["id"]; ?>">View</a>

                <?php if ((int)$p["user_id"] === $loggedUserId): ?>
                    | <a href="editPost.php?id=<?php echo $p["id"]; ?>">Edit</a>
                    | <a href="includes/deletePost.php?id=<?php echo $p["id"]; ?>"
                         onclick="return confirm('Delete this post?');"
                         style="color:red;">Delete</a>
                <?php endif; ?>
            </div>

        </div>
    </div>
<?php endforeach; ?>
</div>

</body>
</html>
