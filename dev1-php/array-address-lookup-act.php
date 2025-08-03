<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>address lookup act</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  </head>
    <div class="card w-25 mx-auto">
        <div class="card-header bg-success text-white">
            <h5>Welcome to the Green Pages</h5>
        </div>
        <div class="card-body">
            <form action="" method="post">
              <select name="name" class="form-select" required>
                <option value="">Select Name</option>

              <?php
                $people = [ 'Mark' => 'London' , 
                            'Louis' => 'Paris' , 
                            'Nina' => 'Barcelona' ,
                            'Michelle' => 'Lisbon' , 
                            'Phillip' => 'Berlin' , 
                            'Tom' => 'Dublin' , 
                            'Ray' => 'Bern' , 
                            'Hans' => 'Rotterdam'  ];

                  foreach($people as $person => $city) {
                    echo "<option value='$person'>$person</option>";
                  }
                ?>
              </select>   
              <button type="submit" name="btn_submit" class="btn btn-success mt-3">Submit</button>
            </form>
          <?php
           if(isset($_POST['btn_submit'])) {
            $person_name = $_POST['name'];
            $city = $people[$person_name];
            echo "$person_name lives in $city";
            
           }
           ?>

        </div>
    </div>  
  <body>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>