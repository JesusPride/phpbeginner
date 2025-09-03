<div class="container">
    <?php require_once "./pages/header-home.php"; ?>

    <div class="container-fluid my-3">
        <div class="row">
            <div class="col-12 col-md-8">
                <div class="row">
                    <?php
                    for ($i = 1; $i <= 6; $i++) {
                    ?>
                        <div class="col-12 col-sm-6 col-lg-4 mt-2">
                            <div class="card">
                                <img src="https://www.sciencebuddies.org/O6w7RpDi-wahn7yH33a3KcEzees=/1280x960/-/https/careerdiscovery.sciencebuddies.org/cdn/Files/19713/5/web-developer-designer-main.jpg" class="card-img-top" alt="..." style="height: 200px; width: 100%;">
                                <div class="card-body">
                                    <h5 class="card-title">Card title</h5>
                                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                    <a href="#" class="btn btn-primary">Go somewhere</a>
                                </div>
                            </div>
                        </div>
                    <?php
                    }
                    ?>

                </div>
            </div>
            <div class="col-12 col-md-4 mt-3 mt-md-0">
                <!-- sidebar -->
                <div class="border p-3">
                    <form action="">
                        <div class="form-group">
                            <h4 for="">Search</h4>
                            <input type="text" class="form-control" id="" palceholder="Enter search term">
                        </div>
                        <button type="submit" class="btn btn-dark mt-2">search</button>
                    </form>
                </div>

                <div class="border p-3">
                    <h4>Categories</h4>
                    <ul>
                        <?php
                        for ($i = 0; $i <= 3; $i++) {
                        ?>
                            <li>
                                <a href="">Links <?php echo $i; ?></a>
                            </li>
                        <?php
                        }
                        ?>

                    </ul>
                </div>
            </div>
        </div>
    </div>
    <?php require_once "./pages/footer-home.php"; ?>
</div>