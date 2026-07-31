<?php
session_start(); 
?>
<!-- start header -->
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
    <link rel="icon" type="image/png" href="images/logo.jpg">
    <title><?php echo isset($pageTitle)?$pageTitle:'NotesApp';?></title>
</head>

<body>
    <!-- start navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="index.php"><b>Notes</b><small>App</small></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
        <?php
        if(!isset($_SESSION['id'])){
        echo '
        </ul>
            <a href="login.php">
                <div class="btn btn-success mr-2">Login</div>
            </a>
            <a href="sigin.php">
                <div class="btn btn-success">Sign In</div>
            </a>';
        }
        else{
            echo '
                <li class="nav-item">
                    <a class="nav-link" href="notes.php">Notes</a>
                </li>
            </ul>
            <h4 class=" mx-2 ">Hello, '.$_SESSION['username'].'</h4>
            <a href="/controller/logout.php">
                <div class="btn btn-success">Logout</div>
            </a>';
        }
        ?>
        </div>
    </nav>
    <!-- end navbar -->
<!-- end header -->    
