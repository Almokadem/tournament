<?php
require "pdo.php";
$id=$_GET["id"];
$stmt=$pdo->prepare("SELECT * FROM teams WHERE id=$id");
$stmt->execute();
$teams=$stmt->fetch(PDO:: FETCH_ASSOC);
$T_name=$teams["team_name"];
$m1=$teams["memb1"];
$m2=$teams["memb2"];
$m3=$teams["memb3"];
$m4=$teams["memb4"];
$m5=$teams["memb5"];
$score=$teams["score"];
if($_SERVER["REQUEST_METHOD"]==="POST"){
if(isset($_POST["submit"])){
$team_name=$_POST["tname"];
$memb1=$_POST["memb1"];
$memb2=$_POST["memb2"];
$memb3=$_POST["memb3"];
$memb4=$_POST["memb4"];
$memb5=$_POST["memb5"];
$scores=$_POST["score"];




if ($team_name && $memb1 && $memb2 && $memb3 && $memb4 && $memb5) {
    // Check if user already exists
    $stmt = $pdo->prepare('UPDATE teams SET team_name = ? , memb1 = ? , memb2 = ? , memb3 = ? , memb4 = ? , memb5 = ? , score = ? WHERE id = ?');
    $stmt->execute([$team_name,$memb1,$memb2,$memb3,$memb4,$memb5,$scores,$id]);
    header("Location: judge.php");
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
    <title>Edit</title>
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
<form  method="POST">
        <label for="tname">Team Name</label><br>
        <input type="text" name="tname" id="tname" value="<?= $T_name?>"><br>
        <label for="memb1">Member 1</label><br>
        <input type="text" name="memb1" id="memb1" value="<?= $m1?>"><br>
        <label for="memb2">Member 2</label><br>
        <input type="text" name="memb2" id="memb2" value="<?= $m2?>"><br>
        <label for="memb3">Member 3</label><br>
        <input type="text" name="memb3" id="memb3" value="<?= $m3?>"><br>
        <label for="memb4">Member 4</label><br>
        <input type="text" name="memb4" id="memb4" value="<?= $m4?>"><br>
        <label for="memb5">Member 5</label><br>
        <input type="text" name="memb5" id="memb5" value="<?= $m5?>"><br>
        <label for="score">Score</label><br>
        <input type="number" name="score" id="score" value="<?= $score?>">
        <input type="submit" name="submit" id="submit" value="Edit">

    </form>

</body>
</html>