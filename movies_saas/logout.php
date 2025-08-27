<?php include('config.php'); ?>
<?php
session_destroy();
header('Location: login.php');
?>
