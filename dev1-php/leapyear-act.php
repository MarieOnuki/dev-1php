<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>How to Identify a Leap Year</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  </head>

  <body>
    <div class="container" >
        <h4 class="card-heder w-50 mx-50">How to Identify a Leap Year</h4>
            <form method="post" class="w-50 mx-auto">
                <div class="mb-3">
                    <input type="number" class="form-control" name="year" required>
                </div>
                <button type="submit" name="submit" class="btn btn-dark w-100">Submit</button>
            </form>
            <div class="card-footer w-50 mx-auto text-center">

            <?php
                if (isset($_POST['submit'])) {
                    $year = $_POST['year'];

                    if ($year % 4 == 0) {
                        if ($year % 100 == 0) {
                            if ($year % 400 == 0) {
                                echo "$year is a leap year.";
                            } else {
                                echo "$year is not a leap year.";
                            }
                        } else {
                            echo "$year is a leap year.";
                        }
                    } else {
                        echo "$year is not a leap year.";
                    }
                }    
            ?>
          </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>
