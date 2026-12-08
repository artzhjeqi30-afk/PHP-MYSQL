<?php
include "db.php";

$result = mysqli_query($connection, "SELECT * FROM players ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Football Players</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
        <h1>Football Players</h1>
        <a class="btn" href="add.php">+ Add Player</a>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Position</th>
                <th>Team</th>
                <th>Age</th>
                <th>Actions</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['position']; ?></td>
                <td><?php echo $row['team']; ?></td>
                <td><?php echo $row['age']; ?></td>
                <td>
                    <a class="edit" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
                    <a class="delete" href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this player?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>