<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>if else</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  </head>
  <body>
    <div class="container mt-5">
        <form method="post" class="w-50 mx-auto">
            <div class="mb-3">
                <input type="number" class="form-control" name="num1" required>
            </div>
            <div class="mb-3">
                <input type="number" class="form-control" name="num2" required>
            </div>
            <button type="submit" name="submit" class="btn btn-dark w-100">Submit</button>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>

<?php
if(isset($_POST['submit'])) {
    $n1 = $_POST['num1'];
    $n2 = $_POST['num2'];

    if($n1 > $n2) {
        $result = $n1 - $n2;
    } else{
        $result = $n1 * $n2;
    }
    echo   "Result:  $result" ;

}

