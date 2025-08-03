<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Consonant or Vowel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
        <h4 class="mb-4 w-50 mx-auto">Consonant or Vowel</h4>
        <form method="post" class="w-50 mx-auto">
            <div class="col-md-6 mb-3">
                <input type="text" class="form-control" name="letter" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary text-center">submit</button>
        </form>
        <div class="w-50 C">
            <?php
            if(isset($_POST['submit'])) {
                $letter = $_POST['letter'];
                
                if(is_numeric($letter)) {
                    echo  " Error, You entered number ";
                }elseif(strlen($letter) > 1) {
                    echo  " Error, Not a single character ";
                }elseif($letter == 'a' || $letter == 'e'|| $letter == 'i' || $letter == 'o' || $letter == 'u' || $letter == 'A' || $letter == 'E' || $letter == 'I' || $letter == 'O' || $letter == 'U') {
                    echo  " Vowel ";
                }else
                    echo  "Consonant";
            }
            ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>z