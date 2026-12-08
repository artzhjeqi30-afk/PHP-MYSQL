<?php
include 'db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM players WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$player = mysqli_fetch_assoc($result);

if (!$player) {
    die("Player not found!");
}

if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $team = $_POST['team'];
    $position = $_POST['position'];
    $nationality = $_POST['nationality'];
    $age = $_POST['age'];

    $sql = "UPDATE players SET
            name = ?,
            surname = ?,
            team = ?,
            position = ?,
            nationality = ?,
            age = ?
            WHERE id = ?";

    $stmt = mysqli_prepare($connection, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssii",
        $name,
        $surname,
        $team,
        $position,
        $nationality,
        $age,
        $id
    );

    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit();
}
?>

<h2>Edit Football Player</h2>

<form method="POST">

    Name:
    <input type="text" name="name"
    value="<?= htmlspecialchars($player['name']) ?>" required><br><br>

    Surname:
    <input type="text" name="surname"
    value="<?= htmlspecialchars($player['surname']) ?>" required><br><br>

    Team:
    <input type="text" name="team"
    value="<?= htmlspecialchars($player['team']) ?>" required><br><br>

    Position:
    <input type="text" name="position"
    value="<?= htmlspecialchars($player['position']) ?>" required><br><br>

    Nationality:
    <input type="text" name="nationality"
    value="<?= htmlspecialchars($player['nationality']) ?>" required><br><br>

    Age:
    <input type="number" name="age"
    value="<?= htmlspecialchars($player['age']) ?>" required><br><br>

    <button type="submit" name="update">Update Player</button>

</form>
