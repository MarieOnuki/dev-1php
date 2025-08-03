<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Foo Bar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  </head>
  <body>
  <div class="container">
    <h4 class="card-header bg-light text-dark w-50 mx-auto mb-3 p-3">Foo Bar</h4>
    <form action="" method="post" class="w-50 mx-auto">
        <div class="mb-3">
            <input type="number" class="form-control" name="start" required>
        </div>
        <div class="mb-3">
            <input type="number" class="form-control" name="end" required>
        </div>
        <button type="submit" name="btn_submit">Submit</button>
    </form>
        <div class="card-footer w-50 mx-auto">
            <?php
            if(isset($_POST['btn_submit'])) {
                $start = $_POST['start'];
                $end = $_POST['end'];

                if($start <= $end) { // _ バグの発見しやすいので３と5の倍数
                    for($i =$start; $i <= $end; $i++){
                        if($i % 3== 0 && $i % 5 == 0) { // 3の倍数かつ、5の倍数なら「FooBar」
                            echo "FooBar";
                        } elseif($i % 3 == 0) { // 3の倍数なら「Foo」
                            echo "Foo ";
                        } elseif($i % 5 == 0) { // 5の倍数なら「Bar」
                            echo "Bar ";
                        } else {
                            echo "$i "; // どれでもないならその数字
                        }
                    } 
                }

            }
            ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>