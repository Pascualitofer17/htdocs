<?php include('config.php'); ?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $movie_id = $conn->real_escape_string($_POST['movie_id']);
    $title = $conn->real_escape_string($_POST['title']);
    $year = $conn->real_escape_string($_POST['year']);
    $poster = $conn->real_escape_string($_POST['poster']);

    $check = $conn->query("SELECT id FROM favorite_movies WHERE user_id='$user_id' AND movie_id='$movie_id'");
    if ($check->num_rows == 0) {
        $conn->query("INSERT INTO favorite_movies (user_id, movie_id, title, year, poster) VALUES ('$user_id', '$movie_id', '$title', '$year', '$poster')");
    }
    header('Location: index.php');
}
?>
