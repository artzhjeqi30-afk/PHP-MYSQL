<?php
require 'config.php';

$sql = "SELECT * FROM students";
$query = $conn->prepare($sql);
$query->execute();
$students = $query->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
</head>
<body>

<form action="add.php" method="POST">
            <input type="number" name="ID" placeholder="ID"></br>
            <input type="text" name="name" placeholder="Name"></br>
            <input type="text" name="email" placeholder="Email"></br>
            <input type="text" name="phone" placeholder="Phone"></br>
            <input type="text" name="course" placeholder="Course"></br>
            <input type="date" name="enrollment_date" placeholder="Enrollment Date"></br>
            <input type ="text" name="status" placeholder="Status"></br>
            <button type="submit" name="submit">Save Information</button>
        </form>
    
</body>
</html>