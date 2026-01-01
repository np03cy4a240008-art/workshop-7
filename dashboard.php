<?php
session_start();

if(!isset($_SESSION['logged_in'])){
    header("Location: login.php");
    exit();
}

$theme = "light";
if(isset($_COOKIE['theme'])){
    $theme = $_COOKIE['theme'];
}

$bg = ($theme === "dark") ? "black" : "white";
$color = ($theme === "dark") ? "white" : "black";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body{
            background-color: <?php echo $bg; ?>;
            color: <?php echo $color; ?>;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Welcome, <?php echo $_SESSION['student_name']; ?></h2>
    <a href="preferences.php">Change Theme</a>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>
