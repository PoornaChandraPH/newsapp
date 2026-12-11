<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NewsApp 2026 - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white text-dark">
    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">NewsApp</a>
            <div class="navbar-nav me-auto">
                <a class="nav-link active" href="index.php">Home</a>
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
        <div class="p-4 mb-4 bg-light border text-center">
            <h1 class="h3 mb-1">Welcome to News App</h1>
            <p class="mb-0 text-muted">Stay updated with the latest news</p>
        </div>

        <?php
        $query = "SELECT * FROM articles ORDER BY id DESC";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='card mb-3'>";
                echo "<div class='card-body'>";
                echo "<small class='text-uppercase text-muted fw-bold'>" . htmlspecialchars($row['category']) . "</small>";
                echo "<h2 class='h5 card-title mt-1'>" . htmlspecialchars($row['title']) . "</h2>";
                echo "<p class='card-text'>" . htmlspecialchars($row['content']) . "</p>";
                echo "<a href='article.php?id=" . $row['id'] . "' class='btn btn-outline-dark btn-sm'>Read More</a>";
                echo "</div>";
                echo "</div>";
            }
        } else {
            echo "<p class='text-muted'>No articles available.</p>";
        }
        ?>
    </main>

    <footer class="container text-center border-top py-3 mt-5 text-muted">
        <p class="mb-0">&copy; 2026 News App</p>
    </footer>
</body>
</html>