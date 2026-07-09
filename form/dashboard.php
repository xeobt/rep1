<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
        dislay: flex;
        font-family: sans-serif;
        font-size: 150%;
        text-align: center;
        background-image: linear-gradient(to bottom right, #2A1AD8, #4E26E2, #7231EC, #953DF5, #B948FF);
        background-repeat: no-repeat;
        background-size: 100% 100%  ;
        height: 100vh;
        align-items: center;
        justify-content: center;
        }
        #s1{
        width: 500px;
        height: 500px;
        margin: auto;
        background-color: rgb(255, 255, 255);
        border-radius: 100px;
        padding-top: 50px;
        padding-bottom: 50px;
        box-shadow: rgb(0, 0, 0) 1px 20px 20px;
        }
        a{
            text-dectoration: none;
            
        }
    </style>
</head>
<body>
    <section id="s1">
        <div class="container">
            <h2>Student Management System</h2>

            <h3>Dashboard</h3>

            <a href="index.php">Register Student</a><br><br>

            <a href="view_students.php">View Students</a><br><br>

            <a href="search.php">Search Student</a><br><br>

            <a href="update.php">Update Student</a><br><br>

            <a href="delete.php">Delete Student</a><br><br>

            <a href="login.php">Logout</a><br>
            
        </div>
    </section>
</body>
</html>