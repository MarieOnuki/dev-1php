<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>for row col act</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  </head>
  <body>
        <div class="container">
          <form action="" method="post" class="w-25 mx-auto">
            <div class="mb-3">
              <label for="num"> Enter number of rows:</label>
              <input type="number"  name="row" class="form-control mb-2" required>
              <br>
              <label for="num"> Enter number of columns:</label>
               <input type="number" name="column" class="form-control mb-2" required>
              <br>
              <button class="mt-3" type="submit" name="btn_submit">Submit</button>
            </div>
              <?php
                  if(isset($_POST['btn_submit'])) {
                    $row = $_POST['row'];
                    $column = $_POST['column'];
                    echo "<table border='1'>";
                      for ($i = 0; $i < $row; $i++) { 
                        echo "<tr>";
                        for ($n = 0; $n < $column; $n++) {
                            echo "<td> * </td>";
                        }
                        echo "</tr>";
                      }
                    }
                    echo "</table>";
              ?>
          </form>
        </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>