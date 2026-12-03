<?php
require 'config.php';

$sql = "SELECT * FROM players";
$query = $conn->prepare($sql);
$query->execute();
$players = $query->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Football Players</title>
</head>
<body>

<style>
    body {
        background-color: #f4f6f9;
        margin 30px;
    }

    h1{
        color : #1e293b;
        text-align: center;
    }

    table{
        width: 100%;
        border-collapse: collapse;
        background-color: white;
        margin-top: 25px;
        border-radius: 10px;
    }

    th{
        background-color: #166534;
        color: white;
        padding: 10px;
        text-align: left;
    }

    td{
        padding: 10px;
        border-bottom: 1px solid #e5e7eb;
    }

    a{
        color: #2563eb;
        text-decoration: none;
    }

    a:hover{
        text-decoration: underline;
    }

</style>

<h1>Football Players</h1>

<a href="add.php">Add New Player</a>

<table border="2">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Surname</th>
        <th>Team</th>
        <th>Position</th>
        <th>Nationality</th>
        <th>Age</th>
    </tr>
    <?php foreach ($players as $player): ?>
    <tr>
        <td><?php echo htmlspecialchars($player['id']); ?></td>
        <td><?php echo htmlspecialchars($player['name']); ?></td>
        <td><?php echo htmlspecialchars($player['surname']); ?></td>
        <td><?php echo htmlspecialchars($player['team']); ?></td>
        <td><?php echo htmlspecialchars($player['position']); ?></td>
        <td><?php echo htmlspecialchars($player['nationality']); ?></td>
        <td><?php echo htmlspecialchars($player['age']); ?></td>
        <td>
            <a href="edit.php?id=<?php echo $player['id']; ?>">Edit</a>
            <a href="delete.php?id=<?php echo $player['id']; ?>" onclick="return confirm('Are you sure you want to delete this player?');">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>