
<div class="container">
    <?php
        if(isset ($_POST['submit'])) {
            $start = $_POST['start'];
            $end = $_POST['end'];

            
            for (; $start <= $end; $start++) {
              echo "$start ";
            } 
        }
    ?>
</div>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  </head>
  <body>
    <form action="" method="post" class="w-50 mx-auto">
      <div class="mb-3">
        <label for="num">Enter Starting Value</label>
        <input type="number" name="start" id="start" autofocus>
      </div>
        <br>
      <div class="mb-3">
        <label for="num">Enter Ending Value</label>
        <input type="number" name="end" id="end" autofocus>
      </div>
        <br>
        <button type="submit" name="submit" class="btn btn-secondary mt-3 mx-auto">Submit</button>
    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>