<?php
//Script Links
require "inc/header.php";
?>
<div class="container">
    <?php
    //Header Content
    require_once "./pages/header-home.php";
    include "inc/process.php"
    ?>
    <div class="d-flex align-items-center justify-content-center py-3">
        <form action="" method="post">
            <h4 class="text-center">Login</h4>
            <?php
            if (isset($error)) {
            ?>
                <div class="alert alert-danger">
                    <strong><?php echo $error ?></strong>
                </div>
            <?php
            } elseif (isset($success)) {
            ?>
                <div class="alert alert-success">
                    <strong><?php echo $success ?></strong>
                </div>
            <?php
            }
            ?>
            <div class="form-group">
                <label for="">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email">
            </div>
            <div class="form-group">
                <label for="">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password">
            </div>
            <hr>
            <p>If not resgistered <a href="register.php">Login</a></p>
            <button type="submit" name="login" class="btn btn-primary my-3">Login</button>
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