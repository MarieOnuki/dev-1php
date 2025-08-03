<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>student's grade</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
        <h3 class="mb-4 w-50 mx-auto">Student's Grade</h3>
        <form method="post" class="w-50 mx-auto">
            <div class="mb-3">
                <input type="number" class="form-control" name="num" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Submit</button>

        </form>
        <div class="w-50 mx-auto">
            <?php
            if(isset($_POST[('submit')])) {
                $num = $_POST['num'];

                if($num >= 90 && $num <= 100) {
                    echo $num . " Excellent ";
                }elseif($num >= 85 && $num <= 89) {
                    echo $num . " Good ";
                }elseif($num >= 80 && $num <= 84) {
                    echo $num . " Fair ";
                }elseif($num >= 75 && $num <= 79) {
                    echo $num . " Poor ";
                }elseif($num >= 60 && $num <= 74) {
                    echo $num . " Fail ";    
                }else {
                    echo $num . " Invalid ";
                }
            }
            ?>
        </div>


    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>