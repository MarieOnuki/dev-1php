<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Arithmetic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="bg-light">

    <div class="container mt-5">
      <div class="card w-50 mx-auto p-4">
        <h3 class="mb-4">Arithmetic</h3>
        <form method="post">
          <div class="mb-3 row align-items-center">
            <label for="num1" class="col-sm-5 col-form-label">First Number</label>
            <div class="col-sm-7">
              <input type="number" name="num1" id="num1" class="form-control">
            </div>
          </div>
          <div class="mb-3 row align-items-center">
            <label for="num2" class="col-sm-5 col-form-label">Second Number</label>
            <div class="col-sm-7">
              <input type="number" name="num2" id="num2" class="form-control">
            </div>
          </div>
          <div class="row">
            <div class="offset-sm-5 col-sm-7">
              <button type="submit" class="btn btn-primary form-control">Submit</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <?php
if (isset($_POST['num1'], $_POST['num2'])) {
    $num1 = (float) $_POST['num1'];
    $num2 = (float) $_POST['num2'];

    echo "<div class='container'>";
      echo '<div class="card w-50 mx-auto bg-dark text-white p-3 mt-3 text-center">';
        echo "<p><strong>First Number:</strong> $num1</p>";
        echo "<p><strong>Second Number:</strong> $num2</p>";
        echo "<p>Sum:" . ($num1 + $num2) . "</p>";
        echo "<p>Difference: " . ($num1 - $num2) . "</p>";
        echo "<p>Product: " . ($num1 * $num2) . "</p>";
        echo "<p>Quotient: " . ($num2 != 0 ? $num1 / $num2 : 'Undefined (division by zero)') . "</p>";
      echo '</div>';
    echo '</div>';
}
?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

