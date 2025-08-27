<!-- index.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Largest of Five Numbers</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>

<body>
<div class="container">
    <h2 class="mt-5">Find the Largest of Five Numbers</h2>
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
        <div class="form-group">
            <label for="num4">Fourth Number:</label>
            <input type="number" class="form-control" name="num4" id="num4" required>
        </div>
        <div class="form-group">
            <label for="num5">Fifth Number:</label>
            <input type="number" class="form-control" name="num5" id="num5" required>
        </div>
        <button type="submit" class="btn btn-primary">Find Largest</button>
    </form>
</div>

<!-- JavaScript for form validation -->
<script>
    document.getElementById('largestForm').addEventListener('submit', function(event) {
        let inputs = document.querySelectorAll('#largestForm input[type="number"]');
        for (let input of inputs) {
            if (input.value === '') {
                alert('Please enter all five numbers.');
                event.preventDefault();
                break;
            }
        }
    });
</script>
</body>
</html>
