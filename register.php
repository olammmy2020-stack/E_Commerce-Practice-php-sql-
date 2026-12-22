<?php @session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="img/icon.png" type="image/png" rel="icon">
</head>

<body class="bg-gray">
    <?php include('nav.php'); ?>
    <section>
        <form action="function/check_register.php" method="POST">
            <div class="container d-flex justify-content-center">
                <div class="col-md-6 col-11 bg-dark-blue border border-info border-2 rounded mt-3 mb-3 p-3 shadow-blue">
                    <div class="row m-2 g-3">
                        <h1 class="text-center fw-bolder text-white ">REGISTRATION</h1>
                        <?php
                            if (isset($_SESSION['used'])) {
                                echo '
                                            <div class="alert alert-danger fw-semibold alert-dismissible" role="alert" id="myAlert">
                                                    This username, email or phone are already used. Please, try again.
                                                <button class="btn-close" data-bs-dismiss="alert"></button>
                                            </div>
                                      ';
                                unset($_SESSION['used']);
                            }

                            if (isset($_SESSION['failed'])) {
                                echo '
                                            <div class="alert alert-success fw-semibold alert-dismissible" role="alert" id="myAlert">
                                                    Somethings not right. Please, try again.
                                                <button class="btn-close" data-bs-dismiss="alert"></button>
                                            </div>
                                      ';
                                unset($_SESSION['failed']);
                            }
                            ?>
                        <div class="col-md-6">
                            <label for="username" class="fw-semibold text-gray">Username</label>
                            <input type="text"
                                class="form-control"
                                name="username"
                                placeholder="Enter username"
                                id="username"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="fw-semibold text-gray">Email address</label>
                            <input type="email"
                                class="form-control"
                                name="email"
                                placeholder="Enter email address"
                                pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{3,}$"
                                id="email"
                                required>
                        </div>

                        <div class="col-md-12">
                            <label for="firstname" class="fw-semibold text-gray">First name</label>
                            <input type="text"
                                class="form-control"
                                name="firstname"
                                placeholder="Enter first name"
                                id="firstname"
                                required>
                        </div>

                        <div class="col-md-12">
                            <label for="lastname" class="fw-semibold text-gray">Last name</label>
                            <input type="text"
                                class="form-control "
                                name="lastname"
                                placeholder="Enter last name"
                                id="lastname"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label for="dob" class="fw-semibold text-gray">Date of birth</label>
                            <input type="date"
                                class="form-control"
                                name="dob"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="fw-semibold text-gray">Phone No.</label>
                            <input type="tel"
                                class="form-control"
                                name="phone"
                                placeholder="000-000-0000"
                                id="phone"
                                pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}"
                                maxlength="12"
                                required>
                        </div>

                        <div class="col-md-12">
                            <div class="d-flex mt-2">
                                <hr class="text-white flex-grow-1">
                                <span class="text-center px-3 text-gray fw-semibold">Address</span>
                                <hr class="text-white flex-grow-1">
                            </div>
                            <textarea type="text"
                                class="form-control mt-2"
                                name="address"
                                placeholder="Enter address"></textarea>
                            <hr class="text-white">
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="fw-semibold text-gray">Password</label>
                            <input type="password"
                                class="form-control"
                                name="password"
                                placeholder="Must be 8-20 characters long."
                                id="password"
                                minlength="8"
                                required>

                            <!-- show password -->
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="showPassword">
                                <label for="showPassword" class="form-check-label fw-semibold text-gray">Show password</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="Confirmpassword" class="fw-semibold text-gray">Confirm Password</label>
                            <input type="password"
                                class="form-control"
                                name="password"
                                placeholder="Passwords must be match."
                                id="Confirmpassword"
                                oninput="checkPassword()"
                                minlength="8"
                                required>
                        </div>

                        <div class="text-center m-2" id="Msg"></div>

                        <div class="text-center mt-2">
                            <button class="btn btn-info text-white fw-semibold register-btn" id="Submit">CREATE ACCOUNT</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <div class="text-center">
            <p class="text-gray fw-semibold">Already have an account? <a href="login.php">SIGN-UP</a></p>
        </div>
    </section>
    <?php include('footer.php'); ?>
    <script>
        const inputPass = document.getElementById("password");
        const ConfirmPass = document.getElementById("Confirmpassword");
        const btn = document.getElementById("Submit");
        const msg = document.getElementById("Msg");

        function checkPassword() {
            if (inputPass.value == "" || ConfirmPass.value == "") {
                msg.innerHTML = "";
                btn.disabled = false;
            }
            if (inputPass.value === ConfirmPass.value) {
                msg.innerHTML = "<span class='text-success fw-semibold bg-success-subtle border border-2 border-success p-2 rounded'>Passwords match!</span>";
                btn.disabled = false;
            } else {
                msg.innerHTML = "<span class='text-danger fw-semibold bg-danger-subtle border border-2 border-danger p-2 rounded'>Passwords not match!</span>";
                btn.disabled = true;
            }
        }

        document.addEventListener("DOMContentLoaded", function() {

            const checkbox = document.getElementById("showPassword");

            checkbox.addEventListener("change", function() {

                inputPass.type = this.checked ? "text" : "password";
                ConfirmPass.type = this.checked ? "text" : "password";

            });

        });

    setTimeout(() => {
        document.getElementById("myAlert").remove();
    },3000)
    </script>
</body>

</html>