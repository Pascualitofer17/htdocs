<!-- sum.php -->
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $number1 = $_POST['number1'];
    $number2 = $_POST['number2'];
    $sum = $number1 + $number2;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sum Result</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>

<body>
<div class="container">
    <h2 class="mt-5">Result</h2>
    <p>The sum of <?php echo $number1; ?> and <?php echo $number2; ?> is: <strong><?php echo $sum; ?></strong></p>
    <a href="index.php" class="btn btn-secondary">Calculate Again</a>
</div>
</body>
</html>
