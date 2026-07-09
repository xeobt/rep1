<?php

include "db.php";

if(isset($_POST['student_id']) && $_POST['student_id'] != ""){

    $student_id = $_POST['student_id'];

    $sql = "SELECT * FROM students WHERE student_id='$student_id'";
}else{
    $sql = "SELECT * FROM students";
}

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        table, th, td, tr {
            border: 1px solid black;
        }

        th, td, tr {
            padding: 10px;
            text-align: left;
        }
        body{
            text-align: center;
        }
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
        width: 1100px;
        height: fit-content;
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
        <h2>Student List</h2>

        <form method="post">
        <label>Search By Student ID</label><br><br>

        <input type="text" name="student_id">
        <input type="submit" value="search">

        <br><br>

        <table>
            <tr>
                <th>Full Name</th>
                <th>Student</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Departament</th>
                <th>Semester</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>

            <?php

            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){

            ?>
            <tr>
                <td><?php echo $row['fullname']; ?></td>
                <td><?php echo $row['student_id']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['departament']; ?></td>
                <td><?php echo $row['semester']; ?></td>
                <td>
                    <a href="update.php?student_id=<?php echo $row["student_id"]; ?>">Update</a>
                </td>

                <td>
                    <a href="delete.php?student_id=<?php echo $row["student_id"]; ?>">Delete</a>
                </td>
            </tr>

            <?php

                }

            }else{

            ?>

            <tr>
                <td colspan="6">No Students Found</td>
            </tr>

            <?php

        }
        $conn->close();

        ?>
        </table>

        <br>

        <a href="dashboard.php">Back to Dashboard</a>

    </section>
</body>
</html>