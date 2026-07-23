<?php

session_start();

$base_path = str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);

if(!isset($_SESSION['user'])){
    header("Location: {$base_path}login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>
<title>Welcome</title>
</head>

<body>

<h1>Login Successful 🎉</h1>

<p>Welcome <?php echo $_SESSION['user']; ?></p>

</body>

</html>