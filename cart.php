<?php
@session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link href="img/icon.png" type="image/png" rel="icon">
</head>

<body>
    <?php
    include('nav.php');
    include('function/database.php');

    if (!isset($_SESSION['user_id'])) {
        $user_id = 0;
    } else {
        $user_id = $_SESSION['user_id'];
    }

    $sql = "SELECT * FROM cart_tb, product_tb WHERE cart_tb.product_id = product_tb.product_id AND cart_tb.user_id =" . $user_id;
    $query = $conn->query($sql);
    ?>
    <section>
        <form action="function/update_qty.php" method="POST">
            <div class="container mt-3 table-responsive">
                <?php
                if (isset($_SESSION['update'])) {
                    echo '
                        <div class="container mt-2">
                            <div class="alert alert-dismissible alert-success fw-semibold" role="alert" id="myAlert">
                                    Cart has been updated!
                                <button class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    ';
                    unset($_SESSION['update']);
                }

                if (isset($_SESSION['notenough'])) {
                    echo '
                        <div class="container mt-2">
                            <div class="alert alert-dismissible alert-danger fw-semibold" role="alert" id="myAlert">
                                    Product stock is not enough! Please, try again.
                                <button class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    ';
                    unset($_SESSION['notenough']);
                }
                ?>
                <div class="bg-info rounded-top container">
                    <h1 class="text-light text-center p-3">Cart</h1>
                </div>
                <?php if ($query->num_rows == 0) { ?>
                    <h1 class="fw-bolder mt-5 text-center">Your cart is empty.</h1>
                <?php } else { ?>
                    <table class="table table-borderless shadow-aqua">
                        <tr class="text-center">
                            <th scope="col">No.</th>
                            <th scope="col">Image</th>
                            <th scope="col">Product</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Price</th>
                            <th scope="col">Action</th>
                        </tr>
                        <?php
                        $i = 1;
                        $total = 0;
                        $total_sub = 0;
                        $total_qty = 0;
                        while ($row = $query->fetch_assoc()) {
                        ?>
                            <tr class="text-center">
                                <td scope="row"><?= $i++; ?></td>
                                <td><img src="function/upload/<?= $row['product_img'] ?>" width="100px" height="100px" class="object-fit-cover"></td>
                                <td><?= $row['product_name'] ?></td>
                                <td>
                                    <input type="number" min="1" max="<?= $row['product_qty'] ?>" value="<?= $row['cart_qty'] ?>" class="text-center form-control" name="qty[]">
                                    <input type="hidden" name="id[]" value="<?= $row['product_id'] ?>">
                                </td>
                                <td>฿<?= number_format($row['product_price']) ?></td>
                                <td>
                                    <a href="function/remove_cart.php?id=<?= $row['cart_id'] ?>" class="btn btn-danger">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php
                            $total_sub = $row['product_price'] * $row['cart_qty'];
                            $total += $total_sub;
                            $total_qty += $row['cart_qty'];
                        }
                        ?>
                        <tr class="text-center">
                            <th>Total</th>
                            <th></th>
                            <th></th>
                            <th><?= $total_qty ?></th>
                            <th>฿<?= number_format($total) ?></th>
                            <th>
                                <button type="submit" class="btn btn-dark fw-semibold">Update cart</button>
                            </th>
                        </tr>
                    </table>
                    <div class="text-center m-2">
                        <a href="check_out.php" class="btn btn-info fw-semibold text-white mt-2 " onclick="return confirm('Confirm to check out?')">Check out</a>
                    </div>
                <?php } ?>
            </div>
        </form>
    </section>
    <?php
    include('footer.php');
    ?>
    <script>
        setTimeout(() => {
            document.getElementById('myAlert').remove();
        }, 3000);
    </script>
</body>

</html>