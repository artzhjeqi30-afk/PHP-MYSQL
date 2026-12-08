<?php
include 'db.php';

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $team = $_POST['team'];
    $position = $_POST['position'];
    $nationality = $_POST['nationality'];
    $age = $_POST['age'];

    $sql = "INSERT INTO players (name, surname, team, position, nationality, age)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $connection->prepare($sql);
    $stmt->execute([$name, $surname, $team, $position, $nationality, $age]);

    header("Location: index.php");
    exit();
}
?>

<h2>Add Football Player</h2>

<form method="POST">

    Name:
    <input type="text" name="name" required><br><br>

    Surname:
    <input type="text" name="surname" required><br><br>

    Team:
    <input type="text" name="team" required><br><br>

    Position:
    <input type="text" name="position" required><br><br>

    Nationality:
    <input type="text" name="nationality" required><br><br>

    Age:
    <input type="number" name="age" required><br><br>

    <button type="submit" name="submit">Add Player</button>

</form>
