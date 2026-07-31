<!-- start header -->
<?php
$pageTitle = "Sign In";
include "components/header.php";
if (isset($_GET['passinvalid']) == 'false') {
    echo '<div class="alert alert-primary" role="alert">
  The Password and Confirm Password is not Match!!!
  </div>';
} elseif (isset($_GET['exist']) == 'true') {
    echo '<div class="alert alert-primary" role="alert">
  This email is already exist!!!
  </div>';
} elseif (isset($_GET['noexist']) == 'false') {
    echo '<div class="alert alert-primary" role="alert">
  This email is not register!!!
  </div>';
}
?>
<!-- end header -->

<!-- start section -->
<div class="container mt-3">
    <div class="jumbotron">
        <h1 class="display-4">Sign In</h1>
        <form action="./controller/sigin.php" method="post">
            <div class="form-group">
                <label for="exampleInputEmail1">Username</label>
                <input required type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Name" name="username">
            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Email address</label>
                <input required type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email" name="email">
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Password</label>
                <input required type="password" class="form-control" id="exampleInputPassword1" placeholder="Password" name="password1">
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Confirm Password</label>
                <input required type="password" class="form-control" id="exampleInputPassword1" placeholder="Password" name="password2">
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