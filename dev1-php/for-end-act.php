<div class="container">
    <div class="w-50 mx-auto">
        <?php
            if(isset ($_POST['submit'])){
                $num = $_POST['num'];

                    echo"<p><br>";
                    for ($i = 1; $i <= $num; $i++) {
                        echo $i . " ";
                }
            }
        ?>
    </div>
        <!doctype html>
        <html lang="en">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Ends With</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
        </head>
        <body>
        
        <h4 class="w-50 mx-auto">Ends With</h4>
        <form action="" method="post" class="w-50 mx-auto">
            <label for="num">Enter Value</label>
            <br>
            <input type="number" name="num" id="num" autofocus>
            <br>
            <button type="submit" name="submit" class="btn btn-dark mt-3  mx-auto">submit</button>

        </form>
</div>
 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>