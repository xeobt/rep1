<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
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
        <form>
    </section>
</body>
</html>