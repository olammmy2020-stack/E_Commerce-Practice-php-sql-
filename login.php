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
       <div class="container">
       <!-- Right -->
            <div class="container bg-white rounded col-md-6 col-11 mt-3 p-3 bg-dark-blue shadow-blue border border-2 border-info">
                <div class="row m-2 g-3">
                <h1 class="text-center text-white fw-bolder mt-2">LOG-IN</h1>
                <?php
                    if(isset($_SESSION['login'])){
                        echo'
                                <div class="alert alert-info alert-dismissible fw-semibold" role="alert" id="myAlert">
                                        You have to sign-in before purchase.
                                    <button class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
    
                        ';
                        unset($_SESSION['login']);
                    }

                    if(isset($_SESSION['register'])){
                            echo'
                                    <div class="alert alert-success fw-semibold alert-dismissible" role="alert" id="myAlert">
                                            Register successfully. Please, try to sign-in.
                                        <button class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                            ';
                            unset($_SESSION['register']);
                        }

                        if(isset($_SESSION['ban'])){
                            echo'
                                    <div class="alert alert-danger fw-semibold alert-dismissible" role="alert" id="myAlert">
                                            This username has been banned. Please try again.
                                        <button class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                            ';
                            unset($_SESSION['ban']);
                        }

                        if(isset($_SESSION['logout'])){
                            echo'
                                    <div class="alert alert-success fw-semibold alert-dismissible" role="alert" id="myAlert">
                                            Log-out! Successfully.
                                        <button class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                            ';
                            session_unset();
                            session_destroy();
                        } 
                    if(isset($_SESSION['fail'])){
                        echo'
                                <div class="alert alert-danger border border-danger fw-semibold" role="alert">
                                        Passwords is not correct!
                                </div>
                        ';  
                    unset($_SESSION['fail']);
                    }
                    if(isset($_SESSION['notfound'])){
                        echo'
                                <div class="alert alert-danger border border-danger fw-semibold" role="alert">
                                        User is not found!
                                </div>
                        ';
                        unset($_SESSION['notfound']);
                    }
                ?>
                <div class="col-md-12">
                    <label for="username" class="fw-semibold text-gray">Username</label>
                    <div class="mt-2">
                        <input type="text"
                        class="form-control"
                        name="username"
                        placeholder="Enter username or email"
                        >
                    </div>
                </div>
                <div class="col-md-12">
                    <label for="username" class="fw-semibold text-gray">Password</label>
                    <div class="mt-2">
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
                            <label for="showPassword" class="form-check-label fw-semibold text-gray">
                                Show password
                            </label>
                        </div>
                    </div>
                        <div class="row">
                            <a href="identify_user.php" class="text-end">Forgot password?</a>
                        </div>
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
    <div class="text-center mt-2">
        <p class="fw-semibold text-gray">Don't have an account yet? <a href="register.php">SIGN-IN</a></p>
    </div>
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