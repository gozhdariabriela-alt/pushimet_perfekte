<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pushimet Perfekte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<h1 class="text-center text-primary mt-3">PUSHIMET PERFEKTE</h1>

<div class="d-flex justify-content-around">

    <div class="w-50">
        <form class="w-50 m-auto mt-4 p-3 h-100" action="includes/registerUser.php" method="post">
            <h2 class="text-center">Register</h2>

            <?php if (isset($_SESSION["error_register"])): ?>
                <div class="alert alert-danger">
                    <?php echo $_SESSION["error_register"]; unset($_SESSION["error_register"]); ?>
                </div>
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label">Full Name:</label>
                <input type="text" class="form-control" name="fullname">
            </div>

            <div class="mb-3">
                <label class="form-label">Username:</label>
                <input type="text" class="form-control" name="username">
            </div>

            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="email" class="form-control" name="email">
            </div>

            <div class="mb-3">
                <label class="form-label">Password:</label>
                <input type="password" class="form-control" name="password">
            </div>

            <button type="submit" class="btn btn-primary">Register</button>
        </form>
    </div>

    <div class="w-50">
        <form class="w-50 m-auto mt-4 p-3 h-100" action="includes/loginUser.php" method="post">
            <h2 class="text-center">Login</h2>

            <?php if (isset($_SESSION["error_login"])): ?>
                <div class="alert alert-danger">
                    <?php echo $_SESSION["error_login"]; unset($_SESSION["error_login"]); ?>
                </div>
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="email" class="form-control" name="email">
            </div>

            <div class="mb-3">
                <label class="form-label">Password:</label>
                <input type="password" class="form-control" name="password">
            </div>

            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>

</div>

</body>
</html>
