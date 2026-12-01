<?php

include_once ('config.php');

if(isset($_POST['update'])){

    $id = $_POST['id'];
    $username = $_POST['username'];
    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $enrollment_date = $_POST['enrollment_date'];
    $status = $_POST['status'];

    $sql = "UPDATE students SET username=:username, name=:name, surname=:surname, email=:email, phone=:phone, course=:course, enrollment_date=:enrollment_date, status=:status WHERE id=:id";

    $prep = $conn->prepare($sql);

    $prep->bindParam(':id', $id);
    $prep->bindParam(':name', $name);
    $prep->bindParam(':email', $email);
    $prep->bindParam(':phone', $phone);
    $prep->bindParam(':course', $course);
    $prep->bindParam(':enrollment_date', $enrollment_date);
    $prep->bindParam(':status', $status);

    $prep->execute();

    header("Location: dashboard.php");
}