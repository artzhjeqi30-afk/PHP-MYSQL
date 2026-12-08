<?php
include "db.php";
$result = mysqli_query($connection, "SELECT * FROM players ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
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
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['position']) ?></td>
                <td><?= htmlspecialchars($row['team']) ?></td>
                <td><?= $row['age'] ?></td>
                <td>
                    <a class="edit" href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
                    <a class="delete" href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this player?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6">No players yet.</td></tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>
