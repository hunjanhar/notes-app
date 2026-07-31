<?php
require "../database/database.php";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $heading = $_POST['heading'];
        $description = $_POST['description'];
        $sql_UpdateNote = "UPDATE `note` SET `heading` = '$heading', `description` = '$description' WHERE `note`.`id` = $id; ";
        $connection->exec($sql_UpdateNote);
        header("location: ../notes.php");
    }
}
?>