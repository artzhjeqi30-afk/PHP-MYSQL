<?php

include_once('config.php');

if (isset($_POST['submit'])) {
    $id = trim($_POST['id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);
    $enrollment_date = trim($_POST['enrollment_date']);
    $status = trim($_POST['status']);

    $sql = "INSERT INTO students (id, name, email, phone, course, enrollment_date, status)
            VALUES (:id, :name, :email, :phone, :course, :enrollment_date, :status)";

    $insertSql = $conn->prepare($sql);

    $insertSql->bindParam(':id', $id);
    $insertSql->bindParam(':name', $name);
    $insertSql->bindParam(':email', $email);
    $insertSql->bindParam(':phone', $phone);
    $insertSql->bindParam(':course', $course);
    $insertSql->bindParam(':enrollment_date', $enrollment_date);
    $insertSql->bindParam(':status', $status);


    $insertSql->execute();

    header("Location: dashboard.php");
    exit;
}
