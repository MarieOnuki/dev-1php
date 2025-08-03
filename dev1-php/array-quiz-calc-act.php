<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  </head>
  <body>
    <div class="container mt-3">
        <div class="card w-50 mx-auto text-center">
         <div class="card-header bg-secondary text-white text-center">
                <h5>Quiz calculator</h5>
         </div>
            <div class="card-body">
             <form action="" method="post">
                <input type="number" class="form-control" name="num_quizzes" placeholder="Enter number of quiz" autofocus required>
                <button type="submit" name="btn_submit" class="w-100 mx-auto mt-3 bg-danger text-white">Submit</button>
             </form>
            </div>
        </div>
            
            <?php
            if(isset($_POST['btn_submit'])) {
             $num_quizzes = $_POST['num_quizzes'];

                echo"<form method='post'>";  
                    for($i = 1; $i <=$num_quizzes; $i++) {
                        echo "Quiz $i: <input type='number' name='quizzes[]'><br>";
                    }
                    echo "<button type='submit' name='btn_average' class='mt-3 bg-danger text-white'>average</button>";
                echo "</form>";
            }
            if (isset($_POST['btn_average'])) {
                $quizzes = $_POST['quizzes']; // [80, 85, 83];
                echo "Quizzes Results: <br>";
                $sum = 0; // 80, 165, 248;

                foreach ($quizzes as $quiz) {
                    $sum = $sum + $quiz;
                    // $sum = 80 + 85; = 165           
                    // $sum = 165 + 83; = 248      
                    // $sum = 0 + 80; = 80
                }
                echo "<div class='card-footer bg-success text-white'>";
                
                $average = $sum / count($quizzes);
                // $average = 248 / 3
                // $average = 82.6666
                echo "Average is: " . round($average, 2);
                // Average is: 82.67
                echo "<br>";
            }
            ?>

    </div>
     
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>
