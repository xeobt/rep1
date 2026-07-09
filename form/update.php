<?php
include "db.php";

if (isset($_GET['student_id'])) {

    $student_id = $_GET['student_id'];

    $sql = "SELECT * FROM students WHERE student_id='$student_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        die("Student not found");
    }


    
    if (isset($_POST['update'])) {

    $student_id = $_POST['student_id'];

    $full_name = $_POST['fullname'];

    $email = $_POST['email'];

    $phone = $_POST['phone'];

    $sql = "UPDATE students
            SET fullname='$full_name',
                email='$email',
                phone='$phone'
            WHERE student_id='$student_id'";

            if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
            }
        }


    if ($conn->query($sql)) {
        echo "<h2>Student Updated Successfully!</h2>";
    } else {
        echo "<h2>Error: " . $conn->error . "</h2>";
    }
}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update students</title>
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
        height: 550px;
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
        <h2>Update Student Information</h2>
        <form method="post">

            <label>Student ID</label><br>
            <input type="text" name="student_id" value="<?php echo $row['student_id']; ?>" readonly required><br><br>

            <label>Full Name</label><br>
            <input type="text" name="fullname" value="<?php echo $row['fullname']; ?>" required><br><br>

            <label>Email</label><br>
            <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>

            <label>Phone Number</label><br>
            <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required><br><br>

            <button type="submit" name="update">Submit</button>

        </form>
        
        <br>

        <a href="dashboard.php">Dashboard</a>
    </section>
    
</body>
</html>