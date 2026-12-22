<?php @session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="img/icon.png" type="image/png" rel="icon">
</head>

<body>
    <?php include('nav.php'); ?>
    <section>
        <form action="function/check_register.php" method="POST">
            <?php
            if (isset($_SESSION['used'])) {
                echo '
                        <div class="container mt-2 col-md-8 col-11">
                            <div class="alert alert-danger fw-semibold alert-dismissible" role="alert" id="myAlert">
                                    This username, email or phone are already used. Please, try again.
                                <button class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    ';
                unset($_SESSION['used']);
            }

            if (isset($_SESSION['failed'])) {
                echo '
                        <div class="container mt-2 col-md-8 col-11">
                            <div class="alert alert-success fw-semibold alert-dismissible" role="alert" id="myAlert">
                                    Somethings not right. Please, try again.
                                <button class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    ';
                unset($_SESSION['failed']);
            }
            ?>
            <div class="container col-md-8 shadow-aqua flex-column flex-md-row border rounded bg-dark-blue mt-3 d-flex mb-3 bg-gradient col-11">
                <!-- Right -->
                <div class="col-md-6 bg-white rounded mt-3 mb-3 p-3">
                    <div class="row m-2">
                        <h1 class="text-center text-dark">REGISTRATION</h1>
                        <div class="col-md-6">
                            <label for="username" class="fw-semibold text-muted">Username</label>
                            <input type="text"
                                class="form-control"
                                name="username"
                                placeholder="Example123"
                                id="username"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="fw-semibold text-muted">Email address</label>
                            <input type="email"
                                class="form-control"
                                name="email"
                                placeholder="Example123@gmail.com"
                                pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{3,}$"
                                id="email"
                                required>
                        </div>

                        <div class="col-md-12">
                            <label for="firstname" class="fw-semibold text-muted">First name</label>
                            <input type="text"
                                class="form-control"
                                name="firstname"
                                placeholder="John"
                                id="firstname"
                                required>
                        </div>

                        <div class="col-md-12">
                            <label for="lastname" class="fw-semibold text-muted">Last name</label>
                            <input type="text"
                                class="form-control "
                                name="lastname"
                                placeholder="Doe"
                                id="lastname"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label for="dob" class="fw-semibold text-muted">Date of birth</label>
                            <input type="date"
                                class="form-control"
                                name="dob"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="fw-semibold text-muted">Phone No.</label>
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
                                <hr class="text-dark flex-grow-1">
                                <span class="text-dark text-center px-3 text-muted fw-semibold">Address</span>
                                <hr class="text-dark flex-grow-1">
                            </div>
                            <textarea type="text"
                                class="form-control mt-2"
                                name="address"></textarea>
                            <hr class="text-dark">
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="fw-semibold text-muted">Password</label>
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
                                <label for="showPassword" class="form-check-label fw-semibold text-muted">Show password</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="Confirmpassword" class="fw-semibold text-muted">Confirm Password</label>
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
                            <button class="btn btn-dark" id="Submit">Create Account</button>
                        </div>
                    </div>
                </div>
                <!-- Right -->
                <div class="d-flex justify-content-center align-items-center col-md-6">
                    <div class="text-center">
                        <h1 class="text-light">Welcome to our family!</h1>
                        <p class="text-light-emphasis">We're always welcoming new members.</p>
                        <p class="text-light-emphasis">Thanks for support us!</p>
                        <a href="login.php" class="btn border border-1 border-dark rounded-pill btn-sign-up mt-2">SIGN-IN</a>
                    </div>
                </div>
            </div>
        </form>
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
    </script>
</body>

</html>