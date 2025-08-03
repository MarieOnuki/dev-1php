<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <!-- get -->
      <form action="" method="get">
        <label for="first-name">First Name:</label>
        <input type="text" name="first_name" id="first-name">
        <br>
        <button type="submit">Submit</button>
    
    </form>
    <?php
    $first_name = $_GET['first_name'];

    echo "Hi, I am $first_name!<br>";
    ?>

    <!-- post -->
     <hr>

     <form action="" method="post">
        <label for="name">Name</label>
        <input type="text"name="name" id="name">
        <br>
        <label for="age">Age</label>
        <input type="number" name="age" id="age">
        <br>
        <label for="password">Passeord</label>
        <input type="passeord" name="password">
        <br>
        <label for="email">Email Address</label>
        <input type="text" name="email" id="email">
        <br>
        <button type="submit">Submit<</button>
        <?php
        $name = $_POST['name'];
        $age = $_POST['age'];
        $password = $_POST['password'];
        $email = $_POST['email'];
        echo"My name is $name<br>";
        echo"I am $age<br>";
        echo"Passwaord: $password<br>";
        echo "The email is $email<br>";
        
        ?>
     </form>
    
</body>
</html>