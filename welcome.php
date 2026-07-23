<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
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