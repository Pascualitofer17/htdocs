<!-- check.php -->
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $number = $_POST['number'];
    if ($number % 2 == 0) {
        $result = "Even";
    } else {
        $result = "Odd";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Check Result</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>

<body>
<div class="container">
    <h2 class="mt-5">Result</h2>
    <p>The number <?php echo $number; ?> is: <strong><?php echo $result; ?></strong></p>
    <a href="index.php" class="btn btn-secondary">Check Another Number</a>
</div>
</body>
</html>
