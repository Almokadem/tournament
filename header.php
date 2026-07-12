
    <!-- Spinner End -->
<?php session_start(); ?>

    <!-- Navbar Start -->
    <nav  class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="index.php" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <?php
            
            if(isset($_SESSION["id"])){
                $image=$_SESSION["image"];
                echo "<img src='$image' alt='' class='rounded-circle w-25'>"." ".$_SESSION["username"];
            }
            ?>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="index.php" class="nav-item nav-link text-success">Home</a>
                <a href="student.php" class="nav-item nav-link">Competitors</a>

                <a href="judge.php" class="nav-item nav-link">Judges</a>
            </div>
            <a href="<?php
            if(isset($_SESSION["id"])){
                echo "addteam.php" ;
                // header('Location: index.php');
                // exit;
        }else{
            echo'login.php';
        }
            ?>" class="btn btn-success py-4 px-lg-5 d-none d-lg-block rounded-pill"><?php
            if(isset($_SESSION["role"])){
                    echo "Add team" ;
                    // header('Location: index.php');
                    // exit;
            }else{
                echo'Join Now';
            }
            ?><i class="fa fa-arrow-right ms-3"></i></a>
        </div>
    </nav>