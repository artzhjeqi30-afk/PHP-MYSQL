<?php

include_once ('db.php');

$id = $_GET['id'];

$sql = "DELETE FROM players WHERE id=:id";

$getUser = $conn->prepare($sql);

$getUser->bindParam(':id', $id);

$getUser->execute();

header("Location: index.php");

?>