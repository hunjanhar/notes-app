<?php
require "../database/database.php";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password1'];
    $confirm_password = $_POST['password2'];
    $check_email_exist = false;
    if($password == $confirm_password)
    {
        $sql_login_user = "SELECT * FROM `register` WHERE email = '$email';";
        $check = $connection->prepare($sql_login_user);
        $check->execute();
        $result = $check->fetchAll(PDO::FETCH_ASSOC);
        if($result){
            header("Location: ../sigin.php?exist=true");
            exit();
        }
        else{
            $hash_pass = password_hash($confirm_password,PASSWORD_DEFAULT);
            $sql_create_user = "INSERT INTO `register` (`id`, `username`, `email`, `password`) VALUES (NULL, '$username', '$email', '$hash_pass');";
            $connection->exec($sql_create_user);
            header("Location: ../login.php");
            exit();
        }
        
    }
    else{
        header("Location: ../sigin.php?passinvalid=false");
        exit();
    }
}
?>