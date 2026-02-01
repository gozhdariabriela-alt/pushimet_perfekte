<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: /pushimet_perfekte/loginRegister.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-3">

<div class="d-flex justify-content-between">
    <h2 class="text-primary">New Post</h2>
    <div>
        <a class="me-2" href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<?php if (isset($_SESSION["error_post"])): ?>
    <div class="alert alert-danger">
        <?php echo $_SESSION["error_post"]; unset($_SESSION["error_post"]); ?>
    </div>
<?php endif; ?>

<form action="includes/createPost.php" method="post" enctype="multipart/form-data" class="w-75">

    <div class="mt-3">
        <label class="form-label">Title</label>
        <input class="form-control" name="title">
    </div>

    <div class="mt-3">
        <label class="form-label">Location</label>
        <input class="form-control" name="location">
    </div>

    <div class="mt-3">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="description" rows="5"></textarea>
    </div>

    <div class="mt-3">
        <label class="form-label">Photo </label>
        <input type="file" class="form-control" name="photo">
    </div>

    <button class="btn btn-primary mt-4">Create Post</button>
</form>

</body>
</html>
