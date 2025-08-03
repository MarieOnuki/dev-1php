<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Circumference of a Circle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  </head>
  <div class="container">
    <h4 class="mb-4">Circumference of a Circle</h4>
    <form method="post" class="w-50 mx-50">
        <div class="mb-3">
            <input type="number" class="form-control" name="r" required>
        </div>
        <button type="submit" class="btn btn-primary w-100" name="btn_compute">Submit</button>
    </form>
  </div>
  <body>
    <h1></h1>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>

<?php
function areaCircumference( $r){
    $circumference = 2 * pi() * $r;
    return $circumference;
}

if(isset($_POST['btn_compute'])){
    $r = $_POST['r'];

    $circumference = areaCircumference($r);

    echo "<div class='container'>";
    echo "<A4 class='text-center mt-4'> The circumference is :".round($circumference,2)." </4>";
}

?>