<div class="container">
    <div class="w-50 mx-auto">
        <?php
            if(isset ($_POST['btn_submit'])){
                $num = $_POST['num'];

                $factorial = 1;
                for($i = 1; $i <= $num; $i++) {
                    $factorial = $factorial * $i;
                    echo "$i<br>";
                }
                echo "<div class='mx-auto'> $factorial </div>"; 
            }
        ?>
    </div>
</div>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>factorial-act</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  </head>
  <body>
    <form action="" method="post" class="w-50 mx-auto">
        <div class="mb-3">
            <label for="num">Enter Value:</label>
            <input type="number" name="num" id="num" autofocus>
        </div>
        <br>
        <button type="submit" name="btn_submit" id="submit">Submit</button>
    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>