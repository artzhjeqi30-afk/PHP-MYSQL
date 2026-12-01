<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>

<?php

include_once("config.php");

$getUsers = $conn->prepare("SELECT * FROM students");
$getUsers->execute();
$users = $getUsers->fetchAll();

?>  

    
</body>
</html>