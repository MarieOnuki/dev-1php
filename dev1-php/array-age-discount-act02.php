<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cafe Price Calculator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <div class="container mt-5">
      <?php
        $regular_price = 325.00;

        // Always show the number of people input at the top
        echo "<div class='card w-50 mx-auto text-center'>";
        echo "<div class='card-header bg-light'>";
        echo "<h5>How many people are going to eat?</h5>";
        echo "</div>";
        echo "<div class='card-body'>";
        echo "<form method='post'>";
        echo "<input type='number' class='form-control mb-3' name='num_people' required autofocus>";
        echo "<button type='submit' name='btn_submit' class='btn btn-success'>SUBMIT</button>";
        echo "</form>";
        echo "</div></div>";

        if (isset($_POST['btn_save'])) {
          // Step 3: Show results
          $ages = $_POST['ages'];
          $total = 0;

          echo "<div class='w-50 mx-auto mt-5'>";
          echo "<form method='post'><input type='hidden' name='num_people' value='" . count($ages) . "'><button type='submit' name='btn_submit' class='btn btn-success mb-3'>SUBMIT</button></form>";

          echo "<table class='table table-bordered text-center'>";
          echo "<thead class='bg-dark text-white'><tr><th>AGE</th><th>PRICE</th></tr></thead><tbody>";

          foreach ($ages as $age) {
            if ($age <= 5) {
              $price = 0;
            } elseif ($age <= 10) {
              $price = $regular_price * 0.9;
            } elseif ($age >= 60) {
              $price = $regular_price * 0.95;
            } else {
              $price = $regular_price;
            }
            $total += $price;
            echo "<tr><td>$age</td><td>" . number_format($price, 2) . "</td></tr>";
          }

          echo "</tbody></table>";
          echo "<div class='bg-danger text-white p-2'>Total Price: &yen;" . number_format($total, 2) . "</div>";
          echo "<div class='bg-primary text-white p-2 mt-2'>Number of People: " . count($ages) . "</div>";
          echo "</div>";

            } elseif (isset($_POST['btn_submit'])) {
            // Step 2: Enter ages
            $num_people = $_POST['num_people'];
            echo "<div class='card w-50 mx-auto text-center mt-4'>";
            echo "<div class='card-header bg-light'><h5>Ages of the people attending?</h5></div>";
            echo "<div class='card-body'>";
            echo "<form method='post'>";
            for ($i = 1; $i <= $num_people; $i++) {
                echo "<input type='number' class='form-control mb-2' name='ages[]' placeholder='Age of person $i' required>";
            }
            echo "<button type='submit' name='btn_save' class='btn btn-primary'>SAVE</button>";
            echo "</form>";
            echo "</div></div>";
            }
      ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
