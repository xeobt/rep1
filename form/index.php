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
            height: 25px;
            width: 200px;
            border-radius: 10px;
            box-shadow: black 5px 5px 15px;
            transition: 0.5s;
        }
        #gender{
            width: 15px;
            height: 15px;
            box-shadow: none;
        }
        select{
            height: 40px;
            width: 100px;
        }
        input:hover{
            transform: scale(1.05);
            transition: 0.5s;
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
        button:hover{
            transform: scale(1.05);
            transition: 0.5s;
        }
        #s1{
            width: 500px;
            height: 1200px;
            margin: auto;
            background-color: rgb(255, 255, 255);
            border-radius: 100px;
            padding-top: 50px;
            padding-bottom: 50px;
            box-shadow: rgb(0, 0, 0) 1px 20px 20px;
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
        <h1>Example Form</h1>
        <br>
        <form method="post" action="register.php">
            <label>Full Name: </label><br><input type="text" name="fullname" id="fullname"><br><br>
            <label>Student ID: </label><br><input type="text" name="student_id" id="student_id"><br><br>
            <label>Email: </label><br><input type="email" name="email" id="email"><br><br>
            <label>Phone: </label><br><input type="tel" name="phone" id="phone"><br><br>
            <label>Date Of Birth: </label><br><input type="date" name="dob" id="dob"><br><br>
            <label>Gender: </label><label><br></label><input type="radio" name="gender" id="gender" value="Male"><label>Male</label><br><input type="radio" name="gender" id="gender" value="Female"><label>Female</label><br><input type="radio" name="gender" id="gender" value="Other"><label>Other</label><br><br>
            <label>Department: </label><br><select name="departament" id="departament">
                <option>example1</option>
                <option>example2</option>
                <option>example3</option>
            </select><br><br>
            <label>Semester: </label><br><select name="semester" id="semester">
                <option>example1</option>
                <option>example2</option>
                <option>example3</option>
            </select><br><br>
            <label>Address: </label><br><input type="textarea" name="address" id="address"><br><br>
            <label>Password: </label><br><input type="password" name="password" id="password"><br><br>
            <label>Confirm Password: </label><br><input type="password" name="confirm_passowrd" id="confirm_passowrd"><br><br>
            <button type="submit">Submit</button>
            <br>
            <a href="login.php">Login</a>
        <form>
    </section>
</body>
</html>