<?php
require "../database/database.php";
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql_DeleteNote = "delete from note where id = '$id'";
    $connection->exec($sql_DeleteNote);
    header("Location: ../notes.php");
}


?>