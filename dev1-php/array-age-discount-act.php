<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>array age discount act</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
    <?php
     if (isset($_POST['num_people'])) {
      $num_people = $_POST['num_people'];
      echo "<div class='card w-50 mx-auto text-center mt-4'>";
      echo "<div class='card-header bg-light'><h1>How many people going to eat?</h1></div>";
      echo "<div class='card-body'>";
      echo "<form method='post'>";
        for ($i = 1; $i <= $num_people; $i++) {
          echo "<input type='number' class='form-control mb-2' name='ages[]' placeholder='Enter age here $i' required>";
        }
      echo "<button type='submit' name='btn_save' class='btn btn-primary'>SAVE</button>";
      echo "</form>";

    } elseif (isset($_POST['btn_save'])) {
      $regular_price = 325.00; 
      $ages =$_POST['ages'];
      $total = 0;

      echo "<button type='submit' name='num_people' value='" . count($ages) . "' class='btn btn-success mb-3'>SUBMIT</button>";
    ?>

      <table class='table table-bordered text-center'>
          <thead class='bg-dark text-white'>
            <tr><th>AGE</th><th>PRICE</th></tr>
          </thead>
          <tbody>
            <?php foreach ($ages as $age):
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
            ?>
              <tr>
                <td><?= $age ?></td>
                <td><?= t($price, 2) ?></td>
              </tr>
          </tbody>
        </table>

    <?php
    }

    foreach(){
      
    }
    ?>

        
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>