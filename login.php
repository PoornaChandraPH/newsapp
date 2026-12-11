<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === "admin" && $password === "password123") {
        $_SESSION['logged_in'] = true;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NewsApp 2026 - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white text-dark">
    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">NewsApp</a>
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link" href="category.php?name=Technology">Tech</a>
                <a class="nav-link" href="category.php?name=Sports">Sports</a>
                <a class="nav-link" href="category.php?name=Health">Health</a>
                <a class="nav-link active" href="login.php">Login</a>
            </div>
        </div>
    </nav>

    <main class="container" style="max-width: 420px;">
        <div class="card p-4 mt-4">
            <h2 class="h4 text-center mb-4">Admin Login</h2>

            <?php if (isset($error)) { ?>
                <div class="alert alert-secondary py-2" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php } ?>

            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-dark w-100">Login</button>
            </form>
        </div>
    </main>

    <footer class="container text-center border-top py-3 mt-5 text-muted">
        <p class="mb-0">&copy; 2026 News App</p>
    </footer>
</body>
</html><?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === "admin" && $password === "password123") {
        $_SESSION['logged_in'] = true;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NewsApp 2026 - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white text-dark">
    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">NewsApp</a>
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link" href="category.php?name=Technology">Tech</a>
                <a class="nav-link" href="category.php?name=Sports">Sports</a>
                <a class="nav-link" href="category.php?name=Health">Health</a>
                <a class="nav-link active" href="login.php">Login</a>
            </div>
        </div>
    </nav>

    <main class="container" style="max-width: 420px;">
        <div class="card p-4 mt-4">
            <h2 class="h4 text-center mb-4">Admin Login</h2>

            <?php if (isset($error)) { ?>
                <div class="alert alert-secondary py-2" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php } ?>

            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-dark w-100">Login</button>
            </form>
        </div>
    </main>

    <footer class="container text-center border-top py-3 mt-5 text-muted">
        <p class="mb-0">&copy; 2026 News App</p>
    </footer>
</body>
</html>