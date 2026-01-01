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

if(isset($_POST['save'])){
    $theme = $_POST['theme'];
    setcookie("theme", $theme, time() + (86400 * 7));
}

$bg = ($theme === "dark") ? "black" : "white";
$color = ($theme === "dark") ? "white" : "black";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Preferences</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body{
            background-color: <?php echo $bg; ?>;
            color: <?php echo $color; ?>;
        }
    </style>
</head>
<body>

<form method="post" class="box">
    <h2>Theme Preference</h2>
    <select name="theme">
        <option value="light" <?php if($theme=="light") echo "selected"; ?>>Light</option>
        <option value="dark" <?php if($theme=="dark") echo "selected"; ?>>Dark</option>
    </select>
    <button name="save">Save</button>
    <a href="dashboard.php">Back to Dashboard</a>
</form>

</body>
</html>
