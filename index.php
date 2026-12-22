<?php @session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home page</title>
    <link href="img/icon.png" type="image/png" rel="icon">
</head>

<body>
    <?php include('nav.php'); ?>
    <!-- Hero Section -->
    <section class="hero">
        <?php
        if (isset($_SESSION['success'])) {
            echo '
                <div class="container">
                    <div class="alert alert-success alert-dismissible show fade fw-semibold" role="alert" id="myAlert">
                            Welcome back, ' . $_SESSION['user_name'] . '!
                        <button class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            ';
            unset($_SESSION['success']);
        }
        ?>
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6 mb-4">
                    <span class="badge bg-success mb-3">
                        NEW COLLECTION 2026
                    </span>

                    <h1>
                        MOVE BEYOND
                        YOUR LIMITS.
                    </h1>

                    <p class="text-white-emphasis text-white-50 mt-3">
                        Designed for movement.
                        Built for performance.
                    </p>

                    <a href="#products" class="btn btn-info text-light btn-lg fw-semibold mt-3">
                        Explore Collection
                    </a>
                </div>

                <div class="col-lg-6">
                    <img
                        src="img/banner.png"
                        alt="Sport Shoes">
                </div>

            </div>
        </div>
    </section>


    <!-- Categories -->
    <section class="container-fluid py-5 bg-body-secondary ">
        <div class="container">
            <h2 class="section-title text-center mb-4">
                OUR COLLECTION
            </h2>

            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card collection border-0 shadow-md bg-light">
                        <a href="product.php?cate_id=4#product" class="btn">
                            <img src="https://images.unsplash.com/photo-1552346154-21d32810aba3?w=700"
                                class="card-img-top"
                                alt="Running Shoes">
                            <div class="card-body text-center">
                                <h5>RUNNING</h5>
                                <p class="text-muted">Shoes for everyday running.</p>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card collection border-0 shadow-md bg-light">
                        <a href="product.php?cate_id=3#product" class="btn">
                            <img src="https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=700"
                                class="card-img-top"
                                alt="Training Shoes">
                            <div class="card-body text-center">
                                <h5>TRAINING</h5>
                                <p class="text-muted">Designed for your workout.</p>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card collection border-0 shadow-md bg-light">
                        <a href="product.php?cate_id=1#product" class="btn">
                            <img src="https://images.unsplash.com/photo-1495555961986-6d4c1ecb7be3?w=700"
                                class="card-img-top"
                                alt="Lifestyle Shoes">
                            <div class="card-body text-center">
                                <h5>LIFESTYLE</h5>
                                <p class="text-muted">Style meets comfort.</p>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card collection border-0 shadow-md bg-light">
                        <a href="product.php?cate_id=2#product" class="btn">
                            <img src="https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=700"
                                class="card-img-top"
                                alt="Training Shoes">
                            <div class="card-body text-center">
                                <h5>SPORT</h5>
                                <p class="text-muted">For better performance.</p>
                            </div>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- Products -->
    <section id="products" class="bg-white py-5">
        <div class="container">
        <h2 class="section-title text-center mb-5">
            BEST SELLERS
        </h2>

        <div class="row g-4">
            <?php
            include('function/database.php');

            $sqls = "SELECT * FROM product_tb,cate_tb WHERE product_tb.cate_id = cate_tb.cate_id LIMIT 4";
            $querys = $conn->query($sqls);

            while ($rows = $querys->fetch_assoc()) {
            ?>
                <div class="col-6 col-md-3">
                    <div class="card product-card shadow-aqua border-0">
                        <img src="function/upload/<?= $rows['product_img'] ?>"
                            class="card-img-top"
                            alt="AERON RUN 01">

                        <div class="card-body">
                            <h6><?= $rows['product_name'] ?></h6>
                            <p class="text-muted"><?= $rows['cate'] ?></p>
                            <h5>฿<?= number_format($rows['product_price']) ?></h5>
                            <a href="view_product.php?id=<?= $rows['product_id'] ?>" class="btn text-dark fw-semibold border border-dark  w-100">
                                View Product
                            </a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
        </div>
    </section>


    <!-- About -->
    <section id="about" class="py-5 bg-white">
        <div class="container text-center">

            <h2 class="section-title">ABOUT AERON</h2>

            <p class="text-muted mt-3 mx-auto" style="max-width:650px;">
                AERON is a sports footwear brand created
                for people who believe in movement,
                confidence and limitless possibilities.
                Our mission is to make every step better.
            </p>

        </div>
    </section>
    <!-- Footer -->
    <?php include('footer.php'); ?>
    <script>
        setTimeout(() => {
            document.getElementById('myAlert').remove();
        }, 3000);
    </script>
</body>

</html>