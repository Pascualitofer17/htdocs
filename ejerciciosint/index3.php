<!-- index.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Largest Number Finder</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>

<body>
<div class="container">
    <h2 class="mt-5">Find the Largest of Three Numbers</h2>
    <form action="largest.php" method="POST" id="largestForm">
        <div class="form-group">
            <label for="num1">First Number:</label>
            <input type="number" class="form-control" name="num1" id="num1" required>
        </div>
        <div class="form-group">
            <label for="num2">Second Number:</label>
            <input type="number" class="form-control" name="num2" id="num2" required>
        </div>
        <div class="form-group">
            <label for="num3">Third Number:</label>
            <input type="number" class="form-control" name="num3" id="num3" required>
        </div>
        <button type="submit" class="btn btn-primary">Find Largest</button>
    </form>
</div>

<!-- JavaScript for form validation -->
<script>
    document.getElementById('largestForm').addEventListener('submit', function(event) {
        let num1 = document.getElementById('num1').value;
        let num2 = document.getElementById('num2').value;
        let num3 = document.getElementById('num3').value;
        if (num1 === '' || num2 === '' || num3 === '') {
            alert('Please enter all three numbers.');
            event.preventDefault();
        }
    });
</script>
</body>
</html>
