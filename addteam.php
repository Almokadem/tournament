<?php

require "pdo.php";
if($_SERVER["REQUEST_METHOD"]==="POST"){
if(isset($_POST["submit"])){
$team_name=$_POST["tname"];
$memb1=$_POST["memb1"];
$memb2=$_POST["memb2"];
$memb3=$_POST["memb3"];
$memb4=$_POST["memb4"];
$memb5=$_POST["memb5"];


}

if ($team_name && $memb1 && $memb2 && $memb3 && $memb4 && $memb5) {
    // Check if user already exists
    $stmt = $pdo->prepare('SELECT * FROM teams WHERE team_name = ?');
    $stmt->execute([$team_name]);
    $existingTeam = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($existingTeam) {
    echo "Team already exists.";
    } else {

    $stmt = $pdo->prepare('INSERT INTO teams ( team_name , memb1 , memb2 , memb3 , memb4 , memb5 ) 
    VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$team_name, $memb1, $memb2 , $memb3 , $memb4 , $memb5]);
    header('Location: student.php');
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
    <title>ADD Team</title>
    <link rel="stylesheet" href="regist.css">
    <style>
        form{
            display:flex;
            flex-direction:column;
            height:auto;
            gap:0px;
            position:relative;
            top:0px;
            left:0%;
            margin:auto;
            transform:translateY(0px);
        }
    </style>
</head>
<body>
<div class="background">
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    <form action="addteam.php" method="POST">
        <label for="tname">Team Name</label><br>
        <input type="text" name="tname" id="tname"><br>
        <label for="memb1">Member 1</label><br>
        <input type="text" name="memb1" id="memb1"><br>
        <label for="memb2">Member 2</label><br>
        <input type="text" name="memb2" id="memb2"><br>
        <label for="memb3">Member 3</label><br>
        <input type="text" name="memb3" id="memb3"><br>
        <label for="memb4">Member 4</label><br>
        <input type="text" name="memb4" id="memb4"><br>
        <label for="memb5">Member 5</label><br>
        <input type="text" name="memb5" id="memb5"><br>

        <input type="submit" name="submit" id="submit" value="ADD">

    </form>

</body>
</html>