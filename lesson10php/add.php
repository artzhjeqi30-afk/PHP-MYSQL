<?php

include_once('config.php');

if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $name     = trim($_POST['name']);
    $surname  = trim($_POST['surname']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, name, surname, password, email)
            VALUES (:username, :name, :surname, :password, :email)";

    $insertSql = $conn->prepare($sql);

    $insertSql->bindParam(':username', $username);
    $insertSql->bindParam(':name', $name);
    $insertSql->bindParam(':surname', $surname);
    $insertSql->bindParam(':password', $password);
    $insertSql->bindParam(':email', $email);

    $insertSql->execute();

    header("Location: dashboard.php");
    exit;
}
