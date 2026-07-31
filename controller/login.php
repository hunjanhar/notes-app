<?php
require "../database/database.php";
$login = false;
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $_POST['email'];
    $passowrd = $_POST['password'];
    $sql_login_user = "SELECT * FROM `register` WHERE email = '$email';";
    $check = $connection->prepare($sql_login_user);
    $check->execute();
    $result = $check->fetchAll(PDO::FETCH_ASSOC);
    if($result >= 1){
        foreach($result as $row){
            $login = true;
            if(password_verify($passowrd,$row['password'])){
                session_start();
                $_SESSION['id'] = $row['id'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['username'] = $row['username'];
                header('Location: ../notes.php');
                exit();
            }
            else{
                header("Location: ../login.php?pass=false");
                exit();
            }
        }
    }
    if($login == false){
        header("Location: ../sigin.php?noexist=false");
    }
}


?>