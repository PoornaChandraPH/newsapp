<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

include 'db.php';

if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: index.php");
    exit();
}

if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM articles WHERE id = $delete_id");
    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NewsApp 2026 - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white text-dark">
    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="admin.php">NewsApp Admin</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">View Site</a>
                <a class="nav-link" href="admin.php?action=logout">Logout</a>
            </div>
        </div>
    </nav>

    <main class="container" style="max-width: 900px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 mb-0">Admin Dashboard</h2>
            <a href="add.php" class="btn btn-dark btn-sm">+ Add Article</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th style="width: 160px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT id, title, category FROM articles ORDER BY id DESC";
                    $result = mysqli_query($conn, $query);

                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['category']) . "</td>";
                        echo "<td>";
                        echo "<a href='edit.php?id=" . $row['id'] . "' class='btn btn-outline-dark btn-sm me-1'>Edit</a>";
                        echo "<a href='admin.php?delete=" . $row['id'] . "' class='btn btn-outline-secondary btn-sm' onclick=\"return confirm('Delete this article?');\">Delete</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer class="container text-center border-top py-3 mt-5 text-muted">
        <p class="mb-0">&copy; 2026 News App | Admin Dashboard</p>
    </footer>
</body>
</html>