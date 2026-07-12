<?php
session_start();
require "pdo.php";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $username=$_POST["username"];
    $password=$_POST["pass"];


if($username && $password){
    $stmt=$pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user=$stmt->fetch(PDO::FETCH_ASSOC);
}
if($user && password_verify($password,$user["passwords"])){
    $_SESSION["id"]=$user["id"];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['image'] = $user['image'];
    header('Location: index.php');
    exit;
}
}
// else {
// }
// print_r($user);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        *{
    padding: 0px;
    margin: 0px;
}
body{
    background-color: greenyellow;
}

form{
    height: 400px;
    width: 400px;
    background-color: rgba(255,255,255,0.13);
    position: absolute;
    transform: translate(-50%,-50%);
    top: 50%;
    left: 50%;
    border-radius: 10px;
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255,255,255,0.1);
    box-shadow: 0 0 40px rgba(8,7,16,0.6);
    padding: 50px 35px;
    color: white;
    text-shadow: black 1px 1px 3px;

}
label{
    display: block;
    margin-top: 30px;
    font-size: 20px;
    font-weight: 500;
    font-family: monospace;
}
input{
    display: block;
    height: 50px;
    width: 100%;
    background-color: rgba(255,255,255,0.07);
    border-radius: 15px;
    border: 2px solid black;
    padding: 0 10px;
    margin-top: 8px;
    font-size: 14px;
    font-weight: 300;
}
.background{
    width: 430px;
    height: 520px;
    position: absolute;
    transform: translate(-50%,-50%);
    left: 50%;
    top: 50%;
}
.background .shape{
    height: 200px;
    width: 200px;
    position: absolute;
    border-radius: 50%;
}
.shape:first-child{
    background: linear-gradient(
        #1845ad,
        #23a2f6
    );
    left: -80px;
    top: -80px;
}
.shape:last-child{
    background: linear-gradient(
        to right,
        #ff512f,
        #f09819
    );
    right: -30px;
    bottom: -80px;
}
#submit{
    background-color: darkgreen;
    color: white;
}
    </style>
</head>
<body>
<div class="background">
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    <form action="login.php" method="POST">
        <label for="username">Username</label><br>
        <input type="text" name="username" id="username"><br>
        <label for="pass">Password</label><br>
        <input type="password" name="pass" id="pass"><br>
        <a href="register.php">Create New Account</a>
<br>
        <input type="submit" name="submit" id="submit" value="Login">
    </form>
</body>
</html>