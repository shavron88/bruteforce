<?php
session_start();

$default_username = "admin";
$default_password = "password";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == $default_username && $password == $default_password){

        $_SESSION['user'] = $username;
        header("Location: welcome.php");
        exit();

    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Page</title>

<style>
body{
    font-family: Arial;
    background:#f2f2f2;
}

.login-box{
    width:300px;
    margin:100px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    text-align:center;
}

input{
    width:90%;
    padding:10px;
    margin:10px;
}

button{
    padding:10px 30px;
    background:#007bff;
    color:white;
    border:none;
    border-radius:5px;
}
</style>

</head>

<body>

<div class="login-box">

<h2>Login</h2>

<?php
if(isset($error)){
    echo "<p style='color:red'>$error</p>";
}
?>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<br>

<input type="password" name="password" placeholder="Password" required>

<br>

<button name="login">Login</button>

</form>

</div>

</body>
</html>