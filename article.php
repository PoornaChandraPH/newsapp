<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$query = "SELECT * FROM articles WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) != 1) {
    die("Article not found.");
}

$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($row['title']); ?> - NewsApp 2026</title>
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
                <a class="nav-link" href="login.php">Login</a>
                <a class="nav-link" href="admin.php">Admin</a>
            </div>
            <form class="d-flex" action="search.php" method="GET">
                <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="Search news..." required>
                <button class="btn btn-outline-dark btn-sm" type="submit">Search</button>
            </form>
        </div>
    </nav>

    <main class="container" style="max-width: 850px;">
        <div class="card p-4">
            <small class="text-uppercase text-muted fw-bold"><?php echo htmlspecialchars($row['category']); ?></small>
            <h1 class="h3 mt-2 mb-3"><?php echo htmlspecialchars($row['title']); ?></h1>
            <p class="text-muted small border-bottom pb-3">By Admin | NewsApp 2026</p>
            <p class="mt-2"><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
            <div class="mt-4">
                <a href="index.php" class="btn btn-outline-dark btn-sm">&larr; Back to Home</a>
            </div>
        </div>
    </main>

    <footer class="container text-center border-top py-3 mt-5 text-muted">
        <p class="mb-0">&copy; 2026 News App</p>
    </footer>
</body>
</html>