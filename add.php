<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);

    $sql = "INSERT INTO articles (title, category, content) VALUES ('$title', '$category', '$content')";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Error adding record: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NewsApp 2026 - Add Article</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white text-dark">
    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="admin.php">NewsApp Admin</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="admin.php">Back to Dashboard</a>
                <a class="nav-link" href="index.php">View Site</a>
            </div>
        </div>
    </nav>

    <main class="container" style="max-width: 700px;">
        <div class="card p-4">
            <h2 class="h4 mb-4">Add New Article</h2>

            <form action="add.php" method="POST">
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label">Category</label>
                    <select class="form-select" id="category" name="category">
                        <option value="Technology">Technology</option>
                        <option value="Sports">Sports</option>
                        <option value="Health">Health</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label">Content</label>
                    <textarea class="form-control" id="content" name="content" rows="6" required></textarea>
                </div>

                <button type="submit" class="btn btn-dark">Save Article</button>
                <a href="admin.php" class="btn btn-outline-secondary">Cancel</a>
            </form>
        </div>
    </main>

    <footer class="container text-center border-top py-3 mt-5 text-muted">
        <p class="mb-0">&copy; 2026 News App | Admin Dashboard</p>
    </footer>
</body>
</html>