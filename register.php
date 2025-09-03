<?php
//Script Links
require "inc/header.php";
?>
<div class="container">
    <?php
    //Header Content
    require_once "./pages/header-home.php";
    ?>
    <div class="d-flex align-items-center justify-content-center py-3">
        <form action="inc/process.php" method="post">
            <h4 class="text-center">Register</h4>
            <div class="form-group">
                <label for="">Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter your name">
            </div>
            <div class="form-group">
                <label for="">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email">
            </div>
            <div class="form-group">
                <label for="">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password">
            </div>
            <button type="submit" name="register" class="btn btn-primary my-3">Register</button>
        </form>
    </div>


    <?php
    //Footer Script links
    require_once "./pages/footer-home.php";
    ?>
</div>
<?php
//Footer Header Content
require "inc/footer.php";
?>