<?php
@session_start();
if (!isset($_SESSION['payment'])) {
    header('location: product.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Completed</title>
    <link href="img/icon.png" type="image/png" rel="icon">
</head>

<body>
    <?php
    include('nav.php');
    ?>
    <section>
        <div class="container rounded col-md-2 mt-3 mb-3 shadow-blue border border-1 border-info col-11 p-4">
            <div class="d-flex justify-content-center text-center">
                <h1 class="bg-success-subtle mt-3 p-3 rounded-circle border border-success border-3">
                    <i class="fa-solid fa-check text-success" style="font-size: 100px"></i>
                </h1>
            </div>
            <h5 class="fw-bolder text-success text-center">Payment Completed!</h5>
            <div class="text-center text-gray">
                Payment is completed.
            </div>
            <div class="text-center text-gray">
                Your order is been sent.
            </div>
            <div class="text-center text-gray">
                The recipt has already sent to your email.
            </div>
            <div class="text-center p-3">
                <a href="product.php" class="btn btn-info text-white fw-semibold">BACK</a>
            </div>
        </div>
    </section>
    <?php
    include('footer.php');
    ?>
</body>

</html>