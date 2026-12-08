<?php
include "db.php";

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $position = $_POST['position'];
    $team = $_POST['team'];
    $age = $_POST['age'];

    $sql = "UPDATE players SET name='$name', position='$position', team='$team', age='$age' WHERE id=$id";
    mysqli_query($connection, $sql);

    header("Location: index.php");
}

$result = mysqli_query($connection, "SELECT * FROM players WHERE id=$id");
$player = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Player</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
        <h1>Edit Player</h1>

        <form method="post">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo $player['name']; ?>" required>

            <label>Position</label>
            <input type="text" name="position" value="<?php echo $player['position']; ?>" required>

            <label>Team</label>
            <input type="text" name="team" value="<?php echo $player['team']; ?>" required>

            <label>Age</label>
            <input type="number" name="age" value="<?php echo $player['age']; ?>" required>

            <br><br>
            <button type="submit" name="update">Update</button>
            <a class="back" href="index.php">Cancel</a>
        </form>
    </div>
</body>
</html>