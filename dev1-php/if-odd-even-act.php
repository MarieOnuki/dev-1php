<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> odd or even act</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
        <h4 class="card-header bg-seconsary text-dark w-50 mx-auto">Odd or Even</h4>
        <form method="post"class="w-50 mx-auto">
            <div class="mt-3 mb-3">
            <input type="number" class="form-control" name="num" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary w-50 ">submit</button>
        </form>
        <div class="card-footer w-50 mx-auto">
            <?php
                if (isset($_POST['submit'])) {
                    $num = $_POST['num'];
                    
                    if($num % 2 == 0) {
                        echo "<div class='bg-primary text-white mt-5'>";
                            echo "$num: EVEN";
                        echo "</div>";
                    } else {
                        echo "<div class='bg-danger text-white mt-5'>";
                            echo "$num: ODD";
                        echo"<?div>";

                    }
            }

            ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>