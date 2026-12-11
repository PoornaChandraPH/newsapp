<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NewsApp 2026 - Category</title>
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
        <?php
        $category_name = isset($_GET['name']) ? $_GET['name'] : 'Sports';
        $safe_category = mysqli_real_escape_string($conn, $category_name);
        ?>

        <h2 class="h4 pb-2 mb-4 border-bottom"><?php echo htmlspecialchars($category_name); ?> News</h2>

        <?php
        $query = "SELECT * FROM articles WHERE category = '$safe_category' ORDER BY id DESC";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='card mb-3'>";
                echo "<div class='card-body'>";
                echo "<small class='text-uppercase text-muted fw-bold'>" . htmlspecialchars($row['category']) . "</small>";
                echo "<h3 class='h5 card-title mt-1'>" . htmlspecialchars($row['title']) . "</h3>";
                echo "<p class='card-text'>" . htmlspecialchars($row['content']) . "</p>";
                echo "<a href='article.php?id=" . $row['id'] . "' class='btn btn-outline-dark btn-sm'>Read More</a>";
                echo "</div>";
                echo "</div>";
            }
        } else {
            echo "<p class='text-muted'>No articles found for this category yet.</p>";
        }
        ?>
    </main>

    <footer class="container text-center border-top py-3 mt-5 text-muted">
        <p class="mb-0">&copy; 2026 News App</p>
    </footer>
</body>
</html>