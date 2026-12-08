<?php
include "db.php";

if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $position = $_POST['position'];
    $team = $_POST['team'];
    $age = $_POST['age'];

    $sql = "INSERT INTO players (name, position, team, age) VALUES ('$name', '$position', '$team', '$age')";
    mysqli_query($connection, $sql);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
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
            <input type="number" name="age" required>

            <br><br>
            <button type="submit" name="save">Save</button>
            <a class="back" href="index.php">Cancel</a>
        </form>
    </div>
</body>
</html>