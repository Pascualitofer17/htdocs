<?php include('config.php'); ?>
<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (isset($_GET['movie'])) {
    $movie = urlencode($_GET['movie']);
    $apiKey = $omdb_api_key;

    $url = "http://www.omdbapi.com/?apikey={$apiKey}&s={$movie}";

    $response = file_get_contents($url);
    $data = json_decode($response, true);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados de Búsqueda - Movies SaaS</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Resultados de Búsqueda</h2>
    <a href="index.php" class="btn btn-secondary mb-3">Volver</a>
    <div class="row">
        <?php
        if (isset($data['Search'])) {
            foreach ($data['Search'] as $movie) {
                echo "<div class='col-md-4 mb-4'>
                        <div class='card'>
                            <img src='{$movie['Poster']}' class='card-img-top' alt='{$movie['Title']}'>
                            <div class='card-body'>
                                <h5 class='card-title'>{$movie['Title']}</h5>
                                <p class='card-text'>Año: {$movie['Year']}</p>
                                <form action='favorite.php' method='POST'>
                                    <input type='hidden' name='movie_id' value='{$movie['imdbID']}'>
                                    <input type='hidden' name='title' value='{$movie['Title']}'>
                                    <input type='hidden' name='year' value='{$movie['Year']}'>
                                    <input type='hidden' name='poster' value='{$movie['Poster']}'>
                                    <button type='submit' class='btn btn-success'>Agregar a Favoritos</button>
                                </form>
                            </div>
                        </div>
                    </div>";
            }
        } else {
            echo "<p>No se encontraron resultados.</p>";
        }
        ?>
    </div>
</div>
</body>
</html>
