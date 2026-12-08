<?php
$connection = mysqli_connect("localhost", "root", "", "football_crud");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

?>