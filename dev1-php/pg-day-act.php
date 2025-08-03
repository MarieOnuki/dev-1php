

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Weekday Buttons</title>
    <style>
    </style>
</head>
<body>

<form method="post">
<button type="submit" value="Monday" name="day">Monday</button>
<button type="submit" value="Tuesday" name="day">Tuesday</button>
<button type="submit" value="Wednesday" name="day">Wednesday</button>
<button type="submit" value="Thursday" name="day">Thursday</button>
<button type="submit" value="Friday" name="day">Friday</button>

</form>

<?php 
    if(isset($_POST['day'])) {
        $day =$_POST['day'];//　'Thursday';
        echo "<p>$day</p>";
    }
?>
</body>
</html>
