<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Average</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  </head>
  <body>
    <div class="container mt-5">
      <h2 class="mb-4 text-center">Average</h2>
      <form method="post" class="w-50 mx-auto">
        <div class="mb-3">
          <label for="num1" class="form-label">First Number</label>
          <input type="number" class="form-control" name="num1" required>
        </div>
        <div class="mb-3">
          <label for="num2" class="form-label">Second Number</label>
          <input type="number" class="form-control" name="num2" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Submit</button>
      </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>

<?php
function computeAverage($num1, $num2){
    $average = ($num1 + $num2) / 2;
    displayAverage($average);  
}

function displayAverage($avg){
    echo "<div class='container'>";
    echo "<h4 class='text-center mt-4'>The average is: $avg</h4>";

}
    if (isset($_POST['num1'], $_POST['num2'])) {
        $n1 = $_POST['num1'];
        $n2 = $_POST['num2'];
        $avg = computeAverage($n1, $n2);
}
?>
