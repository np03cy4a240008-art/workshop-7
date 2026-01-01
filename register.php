<?php
include "db.php";

if(isset($_POST['register'])){
    $student_id = $_POST['student_id'];
    $full_name = $_POST['full_name'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO students (student_id, full_name, password_hash)
            VALUES ('$student_id', '$full_name', '$password')";

    if(mysqli_query($conn, $sql)){
        header("Location: login.php");
        exit();
    } else {
        echo "Registration failed: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form method="post" class="box">
    <h2>Register</h2>
    <input type="text" name="student_id" placeholder="Student ID" required>
    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="register">Register</button>
    <a href="login.php">Already have an account?</a>
</form>

</body>
</html>
