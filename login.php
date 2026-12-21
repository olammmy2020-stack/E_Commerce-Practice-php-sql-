<?php @session_start();?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="img/icon.png" type="image/png" rel="icon">
</head>
<body>
    <?php include('nav.php');?>
<section> 
    <form action="function/check_login.php" method="POST"> 
        <?php 
            if(isset($_SESSION['login'])){
                echo'
                    <div class="container col-md-8 col-11 mt-2">
                        <div class="alert alert-info alert-dismissible fw-semibold" role="alert" id="myAlert">
                                You have to sign-in before purchase.
                            <button class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                ';
                unset($_SESSION['login']);
            }

            if(isset($_SESSION['register'])){
                    echo'
                        <div class="container mt-2 col-md-8 col-11">
                            <div class="alert alert-success fw-semibold alert-dismissible" role="alert" id="myAlert">
                                    Register successfully. Please, try to sign-in.
                                <button class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    ';
                    unset($_SESSION['register']);
                }

                if(isset($_SESSION['ban'])){
                    echo'
                        <div class="container mt-2 col-md-8 col-11">
                            <div class="alert alert-danger fw-semibold alert-dismissible" role="alert" id="myAlert">
                                    This username has been banned. Please try again.
                                <button class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    ';
                    unset($_SESSION['ban']);
                }

                if(isset($_SESSION['logout'])){
                    echo'
                        <div class="container mt-2 col-md-8 col-11">
                            <div class="alert alert-success fw-semibold alert-dismissible" role="alert" id="myAlert">
                                    Log-out! Successfully.
                                <button class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    ';
                    session_unset();
                    session_destroy();
                }
        ?>
       <div class="container d-flex col-md-8 flex-column flex-md-row border-0 rounded shadow-aqua mt-3 bg-dark-blue p-4 bg-gradient col-11">
        <!-- Left -->
            <div class="col-md-5 d-flex justify-content-center align-items-center">
                <div class="text-center">
                    <h1 class="text-light mt-4">Welcome back!</h1>
                    <p class="text-light-emphasis">We're happy to see you again.</p>
                    <p><i class="fa-solid fa-face-smile text-light-emphasis"></i></p>
                    <a href="register.php" class="btn mt-2 border border-1 border-dark rounded-pill btn-sign-up">SIGN-UP</a>
                </div>
            </div>
       <!-- Right -->
            <div class="container bg-white rounded col-md-5 p-3">
                <h1 class="text-center text-dark mt-2">LOG-IN</h1>
                <?php 
                    if(isset($_SESSION['fail'])){
                        echo'
                            <div class="container text-center col">
                                <div class="alert alert-danger border border-danger fw-semibold" role="alert">
                                        Passwords is not correct!
                                </div>
                            </div>
                        ';  
                    unset($_SESSION['fail']);
                    }
                    if(isset($_SESSION['notfound'])){
                        echo'
                            <div class="container text-center col">
                                <div class="alert alert-danger border border-danger fw-semibold" role="alert">
                                        User is not found!
                                </div>
                            </div>
                        ';
                        unset($_SESSION['notfound']);
                    }
                ?>
                <div class="col mt-2">
                    <input type="text"
                    class="form-control"
                    name="username"
                    placeholder="Enter username or email"
                    >
                </div>
                <div class="col mt-2">
                    <input type="password"
                    class="form-control"
                    name="password"
                    placeholder="Enter password"
                    id="password"
                    >
                    <div class="form-check mt-2">
                        <input 
                            type="checkbox" 
                            class="form-check-input" 
                            id="showPassword"
                        >
                        <label for="showPassword" class="form-check-label">
                            Show password
                        </label>
                    </div>
                    <div class="row">
                        <a href="identify_user.php" class="text-end">Forgot password?</a>
                    </div>
                </div>
                <div class="col text-center">
                    <button class="btn btn-dark mt-2 mb-2">
                        Sign-in
                    </button>
                </div>
            </div>
        </div>
    </form>
</section>
<!-- Footer -->
 <?php include('footer.php'); ?>
 <script>
        document.addEventListener("DOMContentLoaded", function() {

        const password = document.getElementById("password");
        const checkbox = document.getElementById("showPassword");

        checkbox.addEventListener("change", function() {

            password.type = this.checked ? "text" : "password";

        });
    });

    setTimeout(() => {
        document.getElementById("myAlert").remove();
    }, 3000);
</script>
</body>
</html>