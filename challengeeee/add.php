<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $position = trim($_POST['position']);
    $team     = trim($_POST['team']);
    $age      = (int) $_POST['age'];

    $stmt = mysqli_prepare($connection, "INSERT INTO players (name, position, team, age) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssi", $name, $position, $team, $age);
    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Player</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h1>Add Player</h1>
    <form method="post">
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Position</label>
        <input type="text" name="position" required>

        <label>Team</label>
        <input type="text" name="team" required>

        <label>Age</label>
        <input type="number" name="age" min="15" max="50" required>

        <br><br>
        <button type="submit">Save</button>
        <a class="back" href="index.php">Cancel</a>
    </form>
</div>
</body>
</html>
