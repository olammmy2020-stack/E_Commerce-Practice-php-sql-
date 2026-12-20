<?php @session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change password</title>
    <link href="img/icon.png" type="image/png" rel="icon">
</head>

<body>
    <?php
    include('nav.php');
    $user_id = $_REQUEST['id'];
    ?>
    <section>
        <form action="function/update_password.php" method="POST">
            <div class="container border-0 mt-3 rounded shadow-aqua col-md-4">
                <h1 class="text-center m-2">Change password</h1>
                <hr>
                <input type="hidden" value="<?= $user_id ?>" name="id">
                <div class="row">
                    <div class="col-md-12">
                        <label for="password" class="text-muted fw-semibold">Password</label>
                        <input type="password"
                            class="form-control"
                            name="password"
                            id="password"
                            required
                            placeholder="Enter password">
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label for="password" class="text-muted fw-semibold">Confirm password</label>
                            <input type="password"
                                class="form-control"
                                id="Confirmpassword"
                                required
                                placeholder="Enter confirm password">
                            <!-- show password -->
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="showPassword">
                                <label for="showPassword" class="form-check-label">Show password</label>
                            </div>
                        </div>
                        <div class="text-center" id="Msg"></div>
                        <div class="text-center m-2">
                            <button id="Submit" class="btn btn-dark">Confirm</button>
                        </div>
                    </div>
                </div>
        </form>
    </section>
    <!-- Footer -->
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
                msg.innerHTML = "<span class='text-success fw-semibold'>Passwords match!</span>";
                btn.disabled = false;
            } else {
                msg.innerHTML = "<span class='text-danger fw-semibold'>Passwords not match!</span>";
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