<?php @session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification</title>
    <link href="img/icon.png" type="image/png" rel="icon">
</head>

<body>
    <?php include('nav.php'); ?>
    <section>
        <form action="function/verify_user.php" method="POST">
            <div class="container border mt-3 mb-3 rounded shadow-blue border-2 border-info bg-dark-blue col-md-4 col-11 p-3">
                <?php
                if (isset($_SESSION['notmatch'])) {
                    echo '
                        <div class="container mt-2">
                            <div class="alert alert-dismissible alert-danger fw-semibold" role="alert" id="myAlert">
                                    Information is not match!
                            <button class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div> 
                    ';
                    unset($_SESSION['notmatch']);
                }
                ?>
                <div class="row m-3 g-3">
                    <h1 class="text-center text-white fw-bolder m-2">VERIFICATION</h1>
                    <div class="col-md-12">
                        <label for="username" class="text-gray fw-semibold">Username</label>
                        <input type="text"
                            class="form-control"
                            name="username"
                            id="username"
                            required
                            placeholder="Enter username">
                    </div>
                    <div class="col-md-12">
                        <label for="dob" class="text-gray fw-semibold">Date of birth</label>
                        <input type="date"
                            class="form-control"
                            name="dob"
                            id="dob"
                            required>
                    </div>
                    <div class="text-center mt-3">
                        <button class="btn btn-info text-white fw-semibold">CONFIRM</button>
                    </div>
                </div>
            </div>
        </form>
    </section>
    <!-- Footer -->
    <?php include('footer.php'); ?>
    <script>
        setTimeout(() => {
            document.getElementById("myAlert").remove();
        }, 3000);
    </script>
</body>

</html>