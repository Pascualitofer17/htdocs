<!-- index.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Even or Odd Checker</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>

<body>
<div class="container">
    <h2 class="mt-5">Determine if a Number is Even or Odd</h2>
    <form action="check.php" method="POST" id="evenOddForm">
        <div class="form-group">
            <label for="number">Enter an Integer:</label>
            <input type="number" class="form-control" name="number" id="number" required>
        </div>
        <button type="submit" class="btn btn-primary">Check</button>
    </form>
</div>

<!-- JavaScript for form validation -->
<script>
    document.getElementById('evenOddForm').addEventListener('submit', function(event) {
        let num = document.getElementById('number').value;
        if (num === '') {
            alert('Please enter a number.');
            event.preventDefault();
        }
    });
</script>
</body>
</html>
