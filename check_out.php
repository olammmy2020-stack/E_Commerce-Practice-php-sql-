<?php @session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm order</title>
    <link href="img/icon.png" type="image/png" rel="icon">
</head>

<body>
    <?php
    include('nav.php');
    include('function/database.php');
    ?>
    <section>
        <form action="function/confirm_check_out.php" method="POST">
            <div class="container mt-3 d-flex flex-column flex-md-row mb-3">
                <div class="container col-md-8 rounded me-3 mt-2 shadow-blue bg-dark-blue border border-1 border-info">
                    <h1 class="text-start text-white mt-3">SHIPPING / PAYMENT</h1>
                    <hr>
                    <div class="row g-3 m-3">
                        <h3 class="text-center text-white">SHIPPING ADDRESS</h3>
                        <div class="col-md-12">
                            <input type="text"
                                class="form-control rounded-pill"
                                placeholder="Full name"
                                name="fullname"
                                required>
                        </div>

                        <div class="col-md-12">
                            <input type="text"
                                class="form-control rounded-pill"
                                placeholder="Address"
                                name="address"
                                required>
                        </div>

                        <div class="col-6">
                            <input type="text"
                                class="form-control rounded-pill"
                                placeholder="City"
                                name="city"
                                required>
                        </div>

                        <div class="col-6">
                            <input type="text"
                                class="form-control rounded-pill"
                                placeholder="Zip code"
                                name="zipcode"
                                pattern="[0-9]{3,5}"
                                required>
                        </div>

                        <div class="col-md-12">
                            <input type="email"
                                class="form-control rounded-pill"
                                placeholder="Email"
                                name="email"
                                required>
                        </div>

                        <div class="col-md-12">
                            <input type="tel"
                                class="form-control rounded-pill"
                                placeholder="Phone"
                                name="phone"
                                id="phone"
                                pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}"
                                required>
                        </div>

                        <hr class="text-gray">

                        <h3 class="text-center text-white">
                            CARD INFORMATION
                        </h3>

                        <div class="col-md-12">
                            <label class="text-gray fw-semibold">Card holder name</label>
                            <input type="text"
                                class="form-control rounded-pill"
                                placeholder="John Doe."
                                name="name"
                                required>
                        </div>

                        <div class="col-md-12">
                            <label class="text-gray fw-semibold">Card Number</label>
                            <input type="text"
                                class="form-control rounded-pill"
                                placeholder="1234-5678-9191-1121"
                                name="cardnumber"
                                pattern="[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{4}"
                                required>
                        </div>

                        <div class="col-6">
                            <label class="text-gray fw-semibold">Expiration Date</label>
                            <input type="text"
                                class="form-control rounded-pill"
                                placeholder="MM/YY"
                                name="exp"
                                pattern="[0-9]{2}/[0-9]{2}"
                                required>
                        </div>

                        <div class="col-6">
                            <label class="text-gray fw-semibold">CVV</label>
                            <input type="text"
                                class="form-control rounded-pill"
                                placeholder="123"
                                name="cvv"
                                pattern="[0-9]{3}"
                                required>
                        </div>

                    </div>
                </div>
                <!-- Order summary -->
                <div class="container col-md-4  rounded mt-2 d-flex flex-column shadow-blue bg-dark-blue border border-1 border-info">
                    <h1 class="text-center mt-3 text-white">ORDER SUMMARY</h1>
                    <hr>
                    <?php
                    $sql = "SELECT * FROM cart_tb,product_tb WHERE cart_tb.product_id = product_tb.product_id AND cart_tb.user_id =" . $_SESSION['user_id'];
                    $query = $conn->query($sql);
                    $i = 1;
                    $subtotal = 0;
                    $total = 0;
                    $total_price = 0;
                    $tax = 0;
                    $ship = 0;
                    $WHT = 0;
                    while ($row = $query->fetch_assoc()) {
                    ?>
                        <div class="container table-responsive rounded bg-white">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="text-secondary text-center "> <?= $i++; ?>. </td>
                                    <td class="text-secondary float-start "> <?= $row['product_name'] ?> </td>
                                    <td class="text-secondary float-end "> ฿<?= number_format($row['product_price']) ?> </td>
                                    <td class="text-secondary text-center"> x<?= $row['cart_qty'] ?> </td>
                                </tr>
                            <?php
                            $subtotal = $row['cart_qty'] * $row['product_price'];
                            $total += $subtotal;
                            $tax = $total * 0.07;
                            $WHT = $total * 0.03;
                            $total_price = $total + $tax - $WHT;

                            $_SESSION['total'] = $total_price;
                        }
                            ?>
                            </table>
                        </div>
                        <hr class="text-gray">
                        <div class="mt-auto">
                            <div class="container col-md-12 text-gray">
                                <span>Subtotal</span>
                                <span class="float-end"> ฿<?= number_format($total) ?> </span>
                            </div>

                            <div class="container col-md-12 text-gray">
                                <span>Shipping</span>
                                <span class="float-end text-success"> <i class="fa-solid fa-truck-fast"></i> Free </span>
                            </div>

                            <div class="container col-md-12 text-gray">
                                <span>Tax</span>
                                <span class="float-end"> ฿<?= number_format($tax) ?> </span>
                            </div>

                            <div class="container col-md-12 text-gray">
                                <span>Withholding Tax</span>
                                <span class="float-end"> ฿<?= number_format($WHT) ?> </span>
                            </div>

                            <hr class="text-gray">

                            <h1 class="text-white">฿<?= number_format($total_price) ?></h1>

                            <div class="text-end m-2 ">
                                <button type="submit" class="btn btn-info text-white fw-semibold">CONFIRM</button>
                            </div>

                        </div>
                </div>
            </div>
        </form>
    </section>
    <?php include('footer.php'); ?>
</body>

</html>