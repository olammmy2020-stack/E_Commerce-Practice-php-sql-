<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View product</title>
    <link href="img/icon.png" type="image/png" rel="icon">
</head>

<body>
    <?php
    include('nav.php');
    include('function/database.php');
    $product_id = $_REQUEST['id'];

    $sql = "SELECT * FROM product_tb,cate_tb WHERE product_tb.cate_id = cate_tb.cate_id AND product_tb.product_id = '$product_id'";
    $query = $conn->query($sql);
    $row = $query->fetch_assoc();
    ?>
    <section>
        <div class="container-fluid p-3 mb-3 position-relative">
            <div class="container col-md-12 rounded shadow-blue border-2 border border-info">
                <div class="row ">
                    <!-- IMAGE -->
                    <div class="container p-2 col-md-6">
                        <img src="function/upload/<?= $row['product_img'] ?>"
                            height="400px"
                            width="600px"
                            class="img-fluid w-100 rounded">
                    </div>
                    <!-- detail -->
                    <div class="container p-2 col-md-6">
                        <p class="fs-2 fw-bolder text-white"><?= $row['product_name'] ?></p>
                        <p class="fs-6 text-white"><?= $row['cate'] ?></p>
                        <h3 class="fw-bolder text-white">฿<?= number_format($row['product_price']) ?></h3>
                        <div>
                            <input type="radio" class="btn-check" name="1" id="white" autocomplete="off">
                            <label for="white" class="btn btn-light fw-semibold">WHITE</label>
                            <input type="radio" class="btn-check" name="1" id="black" autocomplete="off">
                            <label for="black" class="btn btn-dark fw-semibold">BLACK</label>
                        </div>
                        <div class="d-flex">
                            <hr class="flex-grow-1 text-white">
                            <span class="px-3 fw-semibold text-gray">Product details</span>
                            <hr class="flex-grow-1 text-white">
                        </div>
                        <div>
                            <p class="text-gray mx-5 overflow-auto"><?= $row['product_des'] ?></p>
                        </div>
                        <hr>
                        <div class="text-end">
                            <a href="function/add_to_cart.php?id=<?= $row['product_id'] ?>" class="btn btn-info fw-semibold text-white">
                                Add to cart <i class="fa-brands fa-opencart"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container bg-secondary-subtle rounded mb-5 mt-3 p-3 shadow-blue">
            <h3 class="fw-bolder text-center">FOR YOU</h3>
            <!-- recommend product -->
            <?php
            $sql_product = "SELECT * FROM product_tb,cate_tb WHERE product_tb.cate_id = cate_tb.cate_id ORDER BY RAND() LIMIT 4";
            $query_product = $conn->query($sql_product);
            ?>
            <div class="row">
                <?php while ($product = $query_product->fetch_assoc()) { ?>
                    <div class="col-12 col-md-3 mb-2 mt-2">
                        <div class="card product-card shadow-aqua border-0">
                            <img src="function/upload/<?= $product['product_img'] ?>" class="card-img-top">
                            <div class="card-body">
                                <h5 class="fw-bold"><?= $product['product_name'] ?></h5>
                                <p1 class="text-muted"><?= $product['cate'] ?></p1>
                                <h5>฿<?= number_format($product['product_price']) ?></h5>
                                <div class="text-center">
                                    <a href="view_product.php?id=<?= $product['product_id'] ?>" class="btn border border-dark fw-semibold text-dark">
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
    <?php include('footer.php'); ?>
</body>

</html>