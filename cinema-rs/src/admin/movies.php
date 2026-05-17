<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Movies Management</title>
<link rel="stylesheet" href="../../public/css/dashboard.css">
<link rel="stylesheet" href="../../public/css/admin-movies.css">
</head>
<body>

<!-- Overlay for mobile -->
<div id="overlay"></div>

<!-- Sidebar -->
<aside id="sidebar">
    <div class="sidebar-header">
        <h2>LiteCinema</h2>
        <button id="closeSidebar" class="close-btn">&times;</button>
    </div>

    <ul class="sidebar-menu">
        <li><a href="dashboard.php">Dashboard</a></li>
        <li class="active"><a href="movies.php">Movies</a></li>
        <li><a href="bookings.php">Bookings</a></li>
        <li><a href="../configs/logout.php" class="logout">Logout</a></li>
    </ul>
</aside>

<!-- Main content -->
<div class="content">
    <button id="openSidebar" class="menu-btn">&#9776;</button>

    <div class="page-header">
        <h1>Movies</h1>
        <button class="add-movie-btn" id="openAddMovieModal">+ Add New Movie</button>
    </div>

    <?php
        session_start();

        if (isset($_SESSION['error'])) {
            echo "<div class='alert error'>".$_SESSION['error']."</div>";
            unset($_SESSION['error']);
        }

        if (isset($_SESSION['success'])) {
            echo "<div class='alert success'>".$_SESSION['success']."</div>";
            unset($_SESSION['success']);
        }
    ?>


    <!-- Movie List -->
    <div class="movie-table-container">
        <table class="movie-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Show Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Example row (dynamic rows will come from PHP loop) -->
                <?php
                include '../configs/db.php';
                $movies = $conn->query("SELECT * FROM movies ORDER BY movie_id DESC");

                if ($movies->num_rows > 0):
                    while ($row = $movies->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo $row['title']; ?></td>
                    <td><?php echo $row['time']; ?></td>
                    <td>
                        <a href="edit-movie.php?id=<?php echo $row['movie_id']; ?>" class="btn-edit">Edit</a>
                        <a href="../configs/delete-movie.php?id=<?php echo $row['movie_id']; ?>" class="btn-delete" onclick="return confirm('Delete this movie?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="4" class="no-data">No movies added yet.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<!-- Add Movie Modal -->
<div id="addMovieModal" class="modal">
    <div class="modal-content">
        <h2>Add New Movie</h2>

        <form action="../configs/save_movies.php" method="POST" enctype="multipart/form-data">

            <label>Movie Title</label>
            <input type="text" name="title" required>

            <label>Show Time</label>
            <input type="time" name="time" required>

            <label>Poster Image</label>
            <input type="file" name="poster_file" accept="image/*">

            <button type="submit" class="submit-btn">Save Movie</button>
            <button type="button" id="closeAddMovieModal" class="close-modal-btn">Cancel</button>

        </form>
    </div>
</div>

<script src="../../public/js/dashboard.js"></script>
<script>
document.getElementById('openAddMovieModal').onclick = () => {
    document.getElementById('addMovieModal').classList.add('show');
    document.getElementById('overlay').classList.add('active');
};
document.getElementById('closeAddMovieModal').onclick = () => {
    document.getElementById('addMovieModal').classList.remove('show');
    document.getElementById('overlay').classList.remove('active');
};
document.getElementById('overlay').onclick = () => {
    document.getElementById('addMovieModal').classList.remove('show');
    document.getElementById('overlay').classList.remove('active');
};
</script>

</body>
</html>
