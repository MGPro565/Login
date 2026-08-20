<?php

use LDAP\Result;
require_once('../config/loader.php');

if (isset($_POST['signin'])) {
    try {
        //parametrs
        $key = $_POST['key'];
        $password = $_POST['password'];

        //sql

        $query = "SELECT * FROM `afrad` WHERE (username = :key OR mobile = :key OR email = :key) AND (password = :password) LIMIT 1 ";

        //stmt

        $stmt = $conn->prepare($query);

        //bind

        $stmt->bindValue(":key", $key);
        $stmt->bindValue(":password", $password);


        //exe

        $stmt->execute();

        $result = $stmt->fetch();

        echo "Created Account";
        header('Location: ../index.php');
    } catch (PDOException $e) {
        echo "Your erorr Message is :" . $e->getMessage();
    }
}