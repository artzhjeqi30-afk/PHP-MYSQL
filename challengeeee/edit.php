<?php
include "db.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = (int) $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $position = trim($_POST['position']);
    $team     = trim($_POST['team']);
    $age      = (int) $_POST['age'];

    $stmt = mysqli_prepare($connection, "UPDATE players SET name=?, position=?, team=?, age=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssii", $name, $position, $team, $age, $id);
    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($connection, "SELECT * FROM players WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$player = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$player) {
    die("Player not found.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Player</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h1>Edit Player</h1>
    <form method="post">
        <label>Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($player['name']) ?>" required>

        <label>Position</label>
        <input type="text" name="position" value="<?= htmlspecialchars($player['position']) ?>" required>

        <label>Team</label>
        <input type="text" name="team" value="<?= htmlspecialchars($player['team']) ?>" required>

        <label>Age</label>
        <input type="number" name="age" min="15" max="50" value="<?= $player['age'] ?>" required>

        <br><br>
        <button type="submit">Update</button>
        <a class="back" href="index.php">Cancel</a>
    </form>
</div>
</body>
</html>
