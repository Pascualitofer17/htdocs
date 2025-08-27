<!-- index.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sum of Two Numbers</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>

<body>
<div class="container">
    <h2 class="mt-5">Calculate the Sum of Two Numbers</h2>
    <form action="sum.php" method="POST" id="sumForm">
        <div class="form-group">
            <label for="number1">First Number:</label>
            <input type="number" class="form-control" name="number1" id="number1" required>
        </div>
        <div class="form-group">
            <label for="number2">Second Number:</label>
            <input type="number" class="form-control" name="number2" id="number2" required>
        </div>
        <button type="submit" class="btn btn-primary">Calculate Sum</button>
    </form>
</div>

<!-- JavaScript for form validation -->
<script>
    document.getElementById('sumForm').addEventListener('submit', function(event) {
        let num1 = document.getElementById('number1').value;
        let num2 = document.getElementById('number2').value;
        if (num1 === '' || num2 === '') {
            alert('Please enter both numbers.');
            event.preventDefault();
        }
    });
</script>
</body>
</html>
