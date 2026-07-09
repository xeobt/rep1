<?php

include "db.php";

if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $email = $_POST['email'];

        $password = $_POST['password'];

        $sql = "SELECT * FROM students WHERE email = '$email' AND password = '$password'";

        $result = $conn->query($sql);

        if($result -> num_rows > 0){
            $_SESSION['email'] = $email;

            header("Location: dashboard.php");
            exit();
        }
        else{
            echo "<h2>Invalid email or password!</h2>";
        }
    }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
        font-family: sans-serif;
        font-size: 150%;
        text-align: center;
        background-color: rgb(204, 204, 204);
        height: 1300px;
        background-image: linear-gradient(to bottom right, #2A1AD8, #4E26E2, #7231EC, #953DF5, #B948FF);
        }
        input{
        height: 30px;
        width: 225px;
        border-radius: 5px;
        box-shadow: black 5px 5px 15px;
        transition: 0.5s;
        font-size: 70%;
        }
        #s1{
        width: 500px;
        height: 350px;
        margin: auto;
        background-color: rgb(255, 255, 255);
        border-radius: 100px;
        padding-top: 50px;
        padding-bottom: 50px;
        box-shadow: rgb(0, 0, 0) 1px 20px 20px;
        }
        button{
        background-color: rgb(0, 140, 255);
        color: white;
        width: 100px;
        height: 50px;
        border-radius: 50px;
        border: none;
        transition: 0.5s;
        }
        a{
            text-decoration: none;
            color: rgb(144, 144, 144);
        }
        a:hover{
            color: black;
            margin-top: 3px;
        }
    </style>
</head>
<body>
    <section id="s1">
        <form method="post">
            <h1>Login</h1>
            <label>Email: </label><br><input type="email" name="email" id="email" placeholder="Email" required><br><br>
            <label>Password: </label><br><input type="password" name="password" id="password" placeholder="Password"><br><br>
            <button type="submit" value="Login">Submit</button>
            <br>
            <a href="index.php">Sign Up</a>
        </form>
    </section>
</body>
</html>