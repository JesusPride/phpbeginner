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

    <div class="container p-3 ">
        <div class="row">
            <div class="col-3">
                <h6>Navigations</h6>
                <ul>
                    <li>
                        <a href="#">Posts</a>
                    </li>
                    <li>
                        <a href="#">Comments</a>
                    </li>
                    <li>
                        <a href="#">Add New Posts</a>
                    </li>
                    <li>
                        <a href="#">Categories</a>
                    </li>
                    <li>
                        <a href="#">Users</a>
                    </li>
                    <li>
                        <a href="#">Add New User</a>
                    </li>
                </ul>
            </div>

            <div class="col-9">
                <h6>All Posts</h6>
                <div class="container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Thumbnail</th>
                                <th scope="col">Title</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">1</th>
                                <td>
                                    <img src="https://srv.carbonads.net/static/30242/4f7f59796c5dda8f5dfc63a40583dfde7cebb050" alt="" style="height: 30px;">
                                </td>
                                <td>Otto</td>
                                <td>Active</td>
                                <td>
                                    <a href="">Edit</a> | <a href="">Delete</a>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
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