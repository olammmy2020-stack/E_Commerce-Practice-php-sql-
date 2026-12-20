<?php
@session_start();
if (!isset($_SESSION['user_id'])) {
    echo "
            <script>
                alert('Please, Log-in');
                window.location.href='login.php';
            </script>
        ";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link href="img/icon.png" type="image/png" rel="icon">
</head>

<body>
    <?php
    include('nav.php');
    include('function/database.php');

    if (!isset($_SESSION['user_id'])) {
        @$user_id = $_REQUEST['user_id'];
    } else {
        @$user_id = $_SESSION['user_id'];
    }

    $sql = "SELECT * FROM user_tb WHERE user_id = '$user_id'";
    $query = $conn->query($sql);
    $user = $query->fetch_assoc();
    ?>
    <section>
        <?php
        if (isset($_SESSION['success'])) {
            echo '
                <div class="container mt-2 d-flex justify-content-center">
                    <div class="alert alert-success col-md-3 text-center fw-semibold" role="alert" id="myAlert">
                        Profile updated!
                    </div>
                </div>
            ';
            unset($_SESSION['success']);
        }
        ?>
        <form action="function/update_profile.php" method="POST" enctype="multipart/form-data">
            <div class="container flex-column flex-md-row mt-2 col-11 rounded shadow-aqua col-md-6">
                <h1 class="text-center text-dark mt-2">Profile</h1>
                <div class="row m-3">
                    <div class="text-center ">
                        <img src="function/upload/<?= $user['user_img'] ?>" width="150px" height="150px" style="border-radius: 50%;">
                    </div>
                    <input type="hidden" name="id" value="<?= $user_id ?>">
                    <div class="col-md-4"></div>
                    <div class="col-md-4 mt-2">
                        <input type="file"
                            class="form-control"
                            name="img">
                    </div>
                    <div class="col-md-4"></div>

                    <div class="col-md-6 mt-2">
                        <label class="text-secondary fw-semibold">Username</label>
                        <input type="text"
                            class="form-control text-muted"
                            value="<?= $user['user_name'] ?>"
                            readonly>
                    </div>

                    <div class="col-md-6 mt-2">
                        <label class="text-secondary fw-semibold">Email address</label>
                        <input type="email"
                            class="form-control text-muted"
                            value="<?= $user['user_email'] ?>"
                            readonly>
                    </div>

                    <div class="col-md-12 mt-2">
                        <label class="text-secondary fw-semibold">Firstname</label>
                        <input type="text"
                            class="form-control"
                            name="firstname"
                            value="<?= $user['user_firstname'] ?>">
                    </div>

                    <div class="col-md-12 mt-2">
                        <label class="text-secondary fw-semibold">Lastname</label>
                        <input type="text"
                            class="form-control"
                            name="lastname"
                            value="<?= $user['user_lastname'] ?>">
                    </div>

                    <div class="col-md-6 mt-2">
                        <label class="text-secondary fw-semibold">Date of birth</label>
                        <input type="text"
                            class="form-control text-muted"
                            readonly
                            value="<?= $user['user_dob'] ?>">
                    </div>

                    <div class="col-md-6 mt-2">
                        <label class="text-secondary fw-semibold ">Phone No.</label>
                        <input type="text"
                            class="form-control text-muted  "
                            readonly
                            value="<?= $user['user_phone'] ?>">
                    </div>

                    <div class="col-md-12">
                        <div class="d-flex mt-2">
                            <hr class="flex-grow-1 text-secondary">
                            <span class="text-secondary fw-semibold text-center px-3">Address</span>
                            <hr class="flex-grow-1 text-secondary">
                        </div>
                        <textarea name="address" class="form-control mt-2"><?= $user['user_address']; ?></textarea>
                        <hr class="text-secondary">
                    </div>

                    <div class="text-center">
                        <button class="btn btn-dark text-white m-2">Update</button>
                    </div>
                </div>
            </div>
            <p class="text-center mt-2">Want to change password? <a href="change_password.php?id=<?= $user['user_id']; ?>">Click here!</a></p>
        </form>
    </section>
    <?php include('footer.php'); ?>
    <script>
        setTimeout(() => {
            document.getElementById("myAlert").remove();
        }, 3000);
    </script>
</body>

</html>