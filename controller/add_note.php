<?php
require "../database/database.php";
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit();
}
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_SESSION['id'];
    $heading = $_POST['heading'];
    $description = $_POST['description'];
    $addNote = "INSERT INTO `note` (`id`, `heading`, `description`, `register_id`) VALUES (NULL, '$heading', '$description', '$id');";
    $connection->exec($addNote);
    header("Location: ../notes.php");
}

?>
