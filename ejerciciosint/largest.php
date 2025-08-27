<!-- largest.php -->
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numbers = array(
        $_POST['num1'],
        $_POST['num2'],
        $_POST['num3'],
        $_POST['num4'],
        $_POST['num5']
    );

    $largest = $numbers[0];
    foreach ($numbers as $number) {
        if ($number > $largest) {
            $largest = $number;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Largest Number Result</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>

<body>
<div class="container">
    <h2 class="mt-5">Result</h2>
    <p>The largest number among <?php echo implode(", ", $numbers); ?> is: <strong><?php echo $largest; ?></strong></p>
    <a href="index.php" class="btn btn-secondary">Try Again</a>
</div>
</body>
</html>
