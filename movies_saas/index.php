<!-- index.php -->
<?php include('config.php'); ?>
<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Movies SaaS</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Bienvenido a Movies SaaS</h2>
    <a href="logout.php" class="btn btn-danger float-right">Cerrar Sesión</a>
    <form action="search.php" method="GET">
        <div class="form-group">
            <label for="movie">Buscar Película:</label>
            <input type="text" class="form-control" name="movie" required>
        </div>
        <button type="submit" class="btn btn-primary">Buscar</button>
    </form>
    <h3>Tus Películas Favoritas</h3>
    <?php
    $user_id = $_SESSION['user_id'];
    $favorites = $conn->query("SELECT * FROM favorite_movies WHERE user_id='$user_id'");
    if ($favorites->num_rows > 0) {
        while ($movie = $favorites->fetch_assoc()) {
            echo "<div class='card mb-3' style='max-width: 540px;'>
                    <div class='row no-gutters'>
                        <div class='col-md-4'>
                            <img src='{$movie['poster']}' class='card-img' alt='{$movie['title']}'>
                        </div>
                        <div class='col-md-8'>
                            <div class='card-body'>
                                <h5 class='card-title'>{$movie['title']}</h5>
                                <p class='card-text'>Año: {$movie['year']}</p>
                                <a href='remove_favorite.php?id={$movie['id']}' class='btn btn-danger'>Eliminar</a>
                            </div>
                        </div>
                    </div>
                </div>";
        }
    } else {
        echo "<p>No tienes películas favoritas.</p>";
    }
    ?>
</div>
</body>
</html>
