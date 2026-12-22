<?php
@session_start();
unset($_SESSION['payment']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>
    <link href="img/icon.png" type="image/png" rel="icon">
</head>

<body>
    <?php
    include('nav.php');
    include('function/database.php');

    $sqls = "SELECT * FROM product_tb,cate_tb WHERE product_tb.cate_id = cate_tb.cate_id LIMIT 4";
    $querys = $conn->query($sqls);
    ?>
    <!-- BEST SALE -->
    <section id="products" class="bg-gray py-5">
        <div class="container border border-2 border-info rounded shadow-blue p-3 col-md-12 col-11">
            <h1 class="section-title text-center text-white mb-3">
                BEST SELLERS
            </h1>
            <div class="row g-4">
                <?php while ($rows = $querys->fetch_assoc()) { ?>
                    <div class="col-12 col-md-3">
                        <div class="card product-card border-0 shadow-aqua border-0">
                            <img src="function/upload/<?= $rows['product_img'] ?>"
                                class="card-img-top img-fluid"
                                alt="AERON RUN 01">

                            <div class="card-body">
                                <h6><?= $rows['product_name'] ?></h6>
                                <p class="text-muted"><?= $rows['cate'] ?></p>
                                <h5>฿<?= number_format($rows['product_price']) ?></h5>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- Product -->
    <section id="product">
        <div class="container col-11 col-md-12 mb-5 mt-3 bg-secondary-subtle rounded p-3 shadow-blue">
            <?php
            date_default_timezone_set("Asia/Bangkok");

            $publish = "UPDATE product_tb SET status_id = 6 WHERE schedule_at <= NOW() AND status_id = 5";
            mysqli_query($conn, $publish);

            if (isset($_REQUEST['cate_id'])) {
                $cate_id = $_REQUEST['cate_id'];
                $sql = "SELECT * FROM product_tb,cate_tb WHERE product_tb.cate_id = cate_tb.cate_id AND product_tb.cate_id = '$cate_id' AND product_tb.status_id = 6";
                $query = $conn->query($sql);
            } else {
                $sql = "SELECT * FROM product_tb,cate_tb WHERE product_tb.cate_id = cate_tb.cate_id AND product_tb.status_id = 6";
                $query = $conn->query($sql);
            }
            ?>
            <!-- Categories -->
            <nav class="navbar navbar-expand-lg navbar-dark rounded mb-2">
                <div class="container">
                    <button class="navbar-toggler" data-bs-target="#category" data-bs-toggle="collapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="category">
                        <nav class="nav flex-column">
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a href="product.php#product" class="nav-link">ALL</a>
                                </li>
                                <?php
                                $sql_cate = "SELECT * FROM cate_tb";
                                $query_cate = mysqli_query($conn, $sql_cate);
                                while ($cate = mysqli_fetch_assoc($query_cate)) {
                                ?>
                                    <li class="nav-item">
                                        <a href="product.php?cate_id=<?= $cate['cate_id'] ?>#product" class="nav-link text-uppercase"><?= $cate['cate'] ?></a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </nav>
                    </div>
                </div>
            </nav>
            <!-- product  -->
            <div class="row">
                <?php
                while ($row = $query->fetch_assoc()) {
                ?>
                    <div class="col-12 col-md-3 mb-2">
                        <div class="card product-card shadow-aqua border-0 rounded">
                            <img src="function/upload/<?= $row['product_img'] ?>" class="card-img-top img-fluid">
                            <div class="card-body">
                                <h5 class="fw-bold"><?= $row['product_name'] ?></h5>
                                <p1 class="text-muted"><?= $row['cate'] ?></p1>
                                <h5>฿<?= number_format($row['product_price']) ?></h5>
                                <div class="text-center">
                                    <a href="view_product.php?id=<?= $row['product_id'] ?>" class="btn border border-dark text-dark fw-semibold">
                                        View Product
                                    </a>
                                    <a href="function/add_to_cart.php?id=<?= $row['product_id'] ?>" class="btn btn-info fw-semibold text-white">
                                        Add to cart <i class="fa-brands fa-opencart"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <?php include('footer.php') ?>
    <script>
        setTimeout(() => {
            document.getElementById("myAlert").remove();
        }, 3000);
    </script>
</body>

</html>