<!-- start header -->
<?php
$pageTitle = "Login";
include "components/header.php";
if (isset($_GET['exist']) == 'false') {
    echo '<div class="alert alert-primary" role="alert">
  This email is not register!!!
  </div>';
} elseif (isset($_GET['pass']) == 'false') {
    echo '<div class="alert alert-primary" role="alert">
  The password is incorrect!!!
  </div>';
}
?>
<!-- end header -->

<!-- start section -->
<div class="container mt-3">
    <div class="jumbotron">
        <h1 class="display-4">Login</h1>
        <form action="./controller/login.php" method="post">
            <div class="form-group">
                <label for="exampleInputEmail1">Email address</label>
                <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email" name="email">
                <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Password</label>
                <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password" name="password">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>
<!-- end section -->

<!-- start footer -->
<?php
include "./components/footer.php";
?>
<!-- end footer -->