<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);

    $sql = "UPDATE articles SET title='$title', category='$category', content='$content' WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM articles WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
    } else {
        die("Article not found.");
    }
} else {
    die("Invalid request. No ID provided.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NewsApp 2026 - Edit Article</title>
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
            <h2 class="h4 mb-4">Edit Article #<?php echo $row['id']; ?></h2>

            <form action="edit.php?id=<?php echo $row['id']; ?>" method="POST">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label">Category</label>
                    <select class="form-select" id="category" name="category">
                        <option value="Technology" <?php if ($row['category'] == 'Technology') echo 'selected'; ?>>Technology</option>
                        <option value="Sports" <?php if ($row['category'] == 'Sports') echo 'selected'; ?>>Sports</option>
                        <option value="Health" <?php if ($row['category'] == 'Health') echo 'selected'; ?>>Health</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label">Content</label>
                    <textarea class="form-control" id="content" name="content" rows="6" required><?php echo htmlspecialchars($row['content']); ?></textarea>
                </div>

                <button type="submit" class="btn btn-dark">Update Article</button>
                <a href="admin.php" class="btn btn-outline-secondary">Cancel</a>
            </form>
        </div>
    </main>

    <footer class="container text-center border-top py-3 mt-5 text-muted">
        <p class="mb-0">&copy; 2026 News App | Admin Dashboard</p>
    </footer>
</body>
</html>