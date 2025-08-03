<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Increasing or Decreasing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
        <h3 class="mb-4 w-50 mx-auto">Incresing or Decreasing</h3>
        <form method="post" class="w-50 mx-auto">
            <div class="mb-3">
                <input type="number" class="form-control" name="num1" required>
            </div>
            <div class="mb-3">
                <input type="number" class="form-control" name="num2" required>
            </div>
            <div class="mb-3">
                <input type="number" class="form-control" name="num3" required>
            </div>
            <button type="submit" name="submit" class="btn btn-secondary">Submit</button>

        </form>
        <div class="w-50 mx-auto">
            <?php
            if(isset($_POST['submit'])) {
                $num1 = $_POST['num1'];
                $num2 = $_POST['num2'];
                $num3 = $_POST['num3'];

                if($num1 < $num2 && $num2 < $num3) {
                    echo "<h5 class='mt-2'>Incresing</h5>";
                } elseif($num1 > $num2 && $num2 > $num3) {
                    echo "<h5 class='mt-2'>Decreasing</h5>";
                } else {
                    echo "<h5 class='mt-2'>Neither</h5>";
                }
            }
            ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>