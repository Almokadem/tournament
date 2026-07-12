<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>student</title>
<?php include "links.php"; ?>
    <style>
        *{
            padding: 0px;
            margin: 0px;
        }
        body{
            background-color: greenyellow;
        }
        table ,th,td{
            border: 2px black solid;
            padding: 10px;
            border-radius: 10px;
        }
        table{
            width: 70%;
            background-color: rgba(255,255,255,0.13);
            position: absolute;
            border-collapse: collapse;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255,255,255,0.1);
            box-shadow: 0 0 40px rgba(8,7,16,0.6);
            padding: 50px 35px;
            font-size: x-large;
            color: white;
            text-shadow: black 1px 1px 3px;
            margin-top:20px;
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
        .center{
            display:flex;
            justify-content:center;
        }
    </style>
    
</head>
<body>
<?php include "header.php"; ?>
    
    <div class="background">
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    <div class="center">
    <table>
        <thead>
        <tr>
            <th>id</th>
            <th>Team Name</th>
            <th>Member 1</th>
            <th>Member 2</th>
            <th>Member 3</th>
            <th>Member 4</th>
            <th>Member 5</th>
            <th>Score</th>
        </tr>
    </thead>
    <tbody>
    <?php
        require "pdo.php";
        $stmt=$pdo->prepare("SELECT * FROM teams");
        $stmt->execute();
        $teams=$stmt->fetchAll();
        foreach($teams as $team){
            $id=$team["id"];
            $t_name=$team["team_name"];
            $m1=$team["memb1"];
            $m2=$team["memb2"];
            $m3=$team["memb3"];
            $m4=$team["memb4"];
            $m5=$team["memb5"];
            $t_score=$team["score"];
            echo "<tr>";
            echo "<td>$id</td>";
            echo "<td>$t_name</td>";
            echo "<td>$m1</td>" ;
            echo "<td>$m2</td>" ;
            echo "<td>$m3</td>" ;
            echo "<td>$m4</td>" ;
            echo "<td>$m5</td>" ;
            echo "<td>$t_score</td>" ;
            echo "</tr>";
        }
        ?>
    </tbody>
    </table>
    </div>
</body>
</html>