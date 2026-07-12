<?php

require "pdo.php";
if($_SERVER["REQUEST_METHOD"]==="POST"){
if(isset($_POST["submit"])){
$username=$_POST["username"];
$pass=$_POST["pass"];
$role=$_POST["role"];
$image=$_FILES["file"];
$image_path=$image["full_path"];
$image_name=$image["name"];
$image_tmp_name=$image["tmp_name"];
$image_dir="upload/". $image_name;
// echo $role;
}
if(!file_exists($image_name)){
    move_uploaded_file($image_tmp_name,$image_dir);
}
if ($username && $pass && $image) {
    // Check if user already exists
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($existingUser) {
    echo "User already exists.";
    } else {
    // Hash the password
    $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);
    // Insert new user
    $stmt = $pdo->prepare('INSERT INTO users (username, passwords, role, image) 
    VALUES (?, ?, ?, ?)');
    $stmt->execute([$username, $hashedPassword, $role,$image_dir]);
    header('Location: login.php');
    exit;
    }
}
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="regist.css">
</head>
<body>
<div class="background">
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    <form action="register.php" method="POST" enctype="multipart/form-data">
        <label for="username">Username</label><br>
        <input type="text" name="username" id="username"><br>
        <label for="pass">Password</label><br>
        <input type="password" name="pass" id="pass"><br>
        <label for="role">Role</label><br>
        <select name="role" id="role" default="Student">
            <option value="Judge">Judge</option>
            <option value="Student">Student</option>
        </select><br>
        <input type="file" style="border:none;text-shadow:1px 1px 5px black;background:transparent;" name="file" id="file">
        <input type="submit" name="submit" id="submit" value="Register">

    </form>

</body>
</html>