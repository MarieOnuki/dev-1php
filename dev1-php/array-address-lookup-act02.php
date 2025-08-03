<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>The Green Pages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <div class="container mt-5">

      <div class="card w-50 mx-auto">
        <div class="card-header bg-success text-white text-center">
          <h4>The Green Pages</h4>
        </div>
        <div class="card-body text-center">
          <form method="post">
            <label for="name" class="form-label">Select a name:</label>
            <select name="name" class="form-select mb-3" required>
              <option value="" disabled selected>Select a person</option>
              <?php
                $people = [
                  "Alice" => "New York",
                  "Bob" => "Paris",
                  "Charlie" => "Tokyo",
                  "Diana" => "Berlin",
                  "Eve" => "Sydney",
                  "Frank" => "Toronto",
                  "Grace" => "Rome",
                  "Henry" => "Madrid",
                  "Ivy" => "Amsterdam",
                  "Jack" => "Cairo",
                  "Karen" => "Osaka",
                  "Leo" => "Beijing",
                  "Mona" => "Seoul",
                  "Nina" => "Dubai",
                  "Oscar" => "London"
                ];

                foreach ($people as $person => $city) {
                  echo "<option value='$person'>$person</option>";
                }
              ?>
            </select>
            <button type="submit" class="btn btn-success">Submit</button>
          </form>

          <?php
            if (isset($_POST['name'])) {
              $selected = $_POST['name'];
              echo "<div class='mt-4'><strong>$selected lives in " . $people[$selected] . ".</strong></div>";
            }
          ?>

        </div>
      </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>