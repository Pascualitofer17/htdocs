<?php include('config.php'); ?>
<?php
if (isset($_GET['id'])) {
    $id = $conn->real_escape_string($_GET['id']);
    $user_id = $_SESSION['user_id'];

    $conn->query("DELETE FROM favorite_movies WHERE id='$id' AND user_id='$user_id'");
}
header('Location: index.php');
?>
