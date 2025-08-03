<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Address Lookup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <div class="container mt-5">
      <div class="card w-50 mx-auto">
        <div class="card-header bg-success text-white">
          <h5>The Green Pages</h5>
        </div>
        <div class="card-body">
          <form method="post">
            <label for="name" class="form-label">Select a name:</label>
            <select name="name" class="form-select mb-3" required>
              <option value="" disabled selected>Select a person</option>
              <?php
                $people = [
                  'Mark' => 'London',
                  'Louis' => 'Paris',
                  'Nina' => 'Barcelona',
                  'Michelle' => 'Lisbon',
                  'Phillip' => 'Berlin',
                  'Tom' => 'Dublin',
                  'Ray' => 'Bern',
                  'Hans' => 'Rotterdam',
                  'Yuki' => 'Tokyo',
                  'Emma' => 'Oslo',
                  'Carlos' => 'Madrid',
                  'Sara' => 'Rome',
                  'Ivan' => 'Moscow',
                  'Anna' => 'Stockholm',
                  'Liam' => 'Vienna'
                ];

                foreach ($people as $person => $city) {
                  echo "<option value='$person'>$person</option>";
                }
              ?>
            </select>
            <button type="submit" name="btn_submit" class="btn btn-success">Submit</button>
          </form>
        </div>

        <!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Address Lookup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <div class="container mt-5">
      <div class="card w-50 mx-auto">
        <div class="card-header bg-success text-white">
          <h5>The Green Pages</h5>
        </div>
        <div class="card-body">
          <form method="post">
            <label for="name" class="form-label">Select a name:</label>
            <select name="name" class="form-select mb-3" required>
              <option value="" disabled selected>Select a person</option>
              <?php
                $people = [
                  'Mark' => 'London',
                  'Louis' => 'Paris',
                  'Nina' => 'Barcelona',
                  'Michelle' => 'Lisbon',
                  'Phillip' => 'Berlin',
                  'Tom' => 'Dublin',
                  'Ray' => 'Bern',
                  'Hans' => 'Rotterdam',
                  'Yuki' => 'Tokyo',
                  'Emma' => 'Oslo',
                  'Carlos' => 'Madrid',
                  'Sara' => 'Rome',
                  'Ivan' => 'Moscow',
                  'Anna' => 'Stockholm',
                  'Liam' => 'Vienna'
                ];

                foreach ($people as $person => $city) {
                  echo "<option value='$person'>$person</option>";
                }
              ?>
            </select>
            <button type="submit" name="btn_submit" class="btn btn-success">Submit</button>
          </form>
        </div>

        <?php if (isset($_POST['btn_submit'])): ?>
          <?php
            $selected_name = $_POST['name'];
            $city = $people[$selected_name] ?? 'unknown';
          ?>
          <div class="card-footer bg-light text-center">
            <strong><?= htmlspecialchars($selected_name) ?></strong> lives in <strong><?= htmlspecialchars($city) ?></strong>
          </div>
        <?php endif; ?>

      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>