<?php
require_once('../config/loader.php');

if (isset($_POST['signup'])) {
    try {
        //parametrs
        $username = $_POST['username'];
        $password = $_POST['password'];
        $mobile = $_POST['mobilenumber'];
        $email = $_POST['email'];


        //sql

        $query = "INSERT INTO afrad SET username=?,password=?,mobile=?,email=?";

        //stmt

        $stmt = $conn->prepare($query);

        //bind

        $stmt->bindValue(1, $username);
        $stmt->bindValue(2, $password);
        $stmt->bindValue(3, $mobile);
        $stmt->bindValue(4, $email);


        //exe

        $stmt->execute();

        // echo "Created Account";
        header('Location: ../index.php');
    } catch (PDOException $e) {
        echo "Your erorr Message is :". $e->getMessage();
    }
}