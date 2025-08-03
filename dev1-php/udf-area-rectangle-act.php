<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Area of Rectangle
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  </head>
    <body>
     <div class="container">
            <h2 class="card-header bg-secondary text-white w-50 mx-auto">Area of Rectangle</h2>
                <form method="post" class="w-50 mx-auto">
                  <div class="mt-3 mb-3">
                    <input type="number" class="form-control" name="length" placeholder="Enter Length" required>
                  </div>
                  <div class="mb-3">
                    <input type="number" class="form-control" name="width" placeholder="Enter Width" required>
                  </div>
                    <button type="submit" name="btn_compute" class="btn btn-dark">Submit</button>
                </form>

        <?php
        function areaRectangle($length, $width){
            $rectangle = ($length * $width);
            return $rectangle;
        }

        if(isset($_POST['btn_compute'])){
            $length = $_POST['length'];
            $width = $_POST['width'];

            $rectangle = areaRectangle($length, $width);

            echo "<div class='container'>";
            echo "<h4 class='text-center mt-4'>The rectangle is: $rectangle</h4>";
        }

        ?>
    </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>

 </body>
</html>
