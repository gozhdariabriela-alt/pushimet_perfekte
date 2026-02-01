<?php
session_start();

// Redirect if the user is not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: /pushimet_perfekte/loginRegister.php");
    exit();
}

// Check ID
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Invalid post ID.");
}

$postId = intval($_GET["id"]);
$userId = intval($_SESSION["user_id"]);

try {
    require_once "includes/dbh.inc.php";

    // Merr postimin vetem nese i perket user-it te loguar
    $query = "SELECT * FROM posts WHERE id = ? AND user_id = ?;";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$postId, $userId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$result) {
        die("No post found with the given ID (or no permission).");
    }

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
    <title>Edit Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
          crossorigin="anonymous">
</head>
<body>

<div class="d-flex justify-content-between">
    <h1 class="mr-auto p-2">Edit Post</h1>
    <a class="p-2" href="dashboard.php">Posts</a>
    <a class="p-2" href="logout.php">Logout</a>
</div>

<?php if (isset($_SESSION["error_update"])): ?>
    <div class="alert alert-danger w-75 ms-5">
        <?php echo $_SESSION["error_update"]; unset($_SESSION["error_update"]); ?>
    </div>
<?php endif; ?>

<form action="includes/updatePost.php" method="post" enctype="multipart/form-data" class="w-75 ms-5">

    <input type="hidden" name="id" value="<?php echo $postId; ?>">

    <div class="form-group mt-3">
        <label for="title">Title</label>
        <input type="text" class="form-control" id="title" name="title"
               value="<?php echo htmlspecialchars($result['title']); ?>">
    </div>

    <div class="form-group mt-3">
        <label for="location">Location</label>
        <input type="text" class="form-control" id="location" name="location"
               value="<?php echo htmlspecialchars($result['location']); ?>">
    </div>

    <div class="form-group mt-3">
        <label for="description">Description</label>
        <textarea name="description" id="description" cols="30" rows="6" class="form-control"><?php
            echo htmlspecialchars($result['description']);
        ?></textarea>
    </div>

    <?php if (!empty($result["photo"])): ?>
        <div class="form-group mt-3">
            <label>Current Photo</label><br>
            <img src="uploads/<?php echo htmlspecialchars($result["photo"]); ?>" style="max-width:250px;">
        </div>
    <?php endif; ?>

    <div class="form-group mt-3">
        <label for="photo">New Photo (optional)</label>
        <input type="file" class="form-control" id="photo" name="photo">
    </div>

    <button type="submit" class="btn btn-primary mt-5">Update Post</button>
</form>

</body>
</html>
