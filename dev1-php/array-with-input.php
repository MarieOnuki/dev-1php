<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Country</title>
</head>
<body>
    <form action="" method="post">
        <label for="num-countries">How many countries have you been to?</label><br>
        <input type="number" name="num_countries" id="num_countries" required>
        <button type="submit" name="btn_set">Set !</button>
    </form>
    
    <?php
       if (isset($_POST['btn_set'])) {
        $num_countries = $_POST['num_countries'];

        echo "<form method='post'>";
            for ($i = 1; $i <= $num_countries; $i++) {
                echo "Country $i: <input type='text' name='countries[]'><br>";
            }
            echo "<button type='submit' name='btn_save'>Save!</button>";
        echo "</form>";
        }

        if (isset($_POST['btn_save'])) {
            $countries = $_POST['countries'];
            echo "You have been to:<br>";

            foreach ($countries as $country) {
                echo "$country";
                echo "<br>";
            }
        }
    ?>

</body>
</html>