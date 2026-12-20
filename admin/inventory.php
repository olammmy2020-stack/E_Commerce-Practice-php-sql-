<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INVENTORY</title>
    <link href="../img/icon.png" type="image/png" rel="icon">
    <link href="https://cdn.datatables.net/v/bs5/dt-3.1.8/r-4.1.1/sb-2.1.1/datatables.min.css" rel="stylesheet" integrity="sha384-5LphB41z5Qo7VCrgBYOYt7Zb89vh88sQO+ETB6h7ikWYR6F4RjjrV+YZ/QkRlPQB" crossorigin="anonymous">
    <script src="https://cdn.datatables.net/v/bs5/dt-3.1.8/r-4.1.1/sb-2.1.1/datatables.min.js" integrity="sha384-1aqpMc3KV3WgYfcUotC9gUGli1A5bbhWD/JVkCsQl4zuwl4Fl5IJvqQxWmbwr6Uz" crossorigin="anonymous"></script>
</head>

<body>
    <?php
    include('../function/database.php');

    $sql = "SELECT 
            COUNT(*) as total_product,
            SUM(CASE WHEN cate_id = 1 THEN product_qty ELSE 0 END) AS lifestyle_qty,
            SUM(CASE WHEN cate_id = 2 THEN product_qty ELSE 0 END) AS sport_qty,
            SUM(CASE WHEN cate_id = 3 THEN product_qty ELSE 0 END) AS training_qty,
            SUM(CASE WHEN cate_id = 4 THEN product_qty ELSE 0 END) AS running_qty
            FROM product_tb";
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($result);

    $life = $data['lifestyle_qty'];
    $sport = $data['sport_qty'];
    $training = $data['training_qty'];
    $run = $data['running_qty'];
    $total = $data['total_product'];
    ?>
    <div class="d-flex min-vh-100">

        <?php include('admin_nav.php'); ?>

        <div class="admin-content flex-grow-1">

            <?php include('moblie_nav.php'); ?>

            <main class="container-fluid p-4">

                <h1 class="fw-bolder">INVERTORY</h1>

                <hr>

                <div class="container-fluid">
                    <div class="col-md-12">
                        <div class="card inventory-card p-3  border-0">
                            <h3 class="fw-bolder">TOTAL PRODUCTS: <span class="text-success"> <?= $total ?> </span> </h3>

                            <div class="container mt-3">
                                <div class="row">
                                    <div class="col-md-3">
                                        <p class="fw-semibold text-info">LIFESTYLE: <span class="text-success"><?= number_format($life) ?></span> </p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="fw-semibold text-info">RUNNING: <span class="text-success"><?= number_format($run) ?></span></p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="fw-semibold text-info">TRAINING: <span class="text-success"><?= number_format($training) ?></span></p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="fw-semibold text-info">SPORT: <span class="text-success"><?= number_format($sport) ?></span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                if (isset($_SESSION['success'])) {
                    echo '
                                <div class="container mt-3">
                                    <div class="alert alert-success alert-dismissible fade show fw-semibold" role="alert" id="myAlert">
                                        <i class="bi bi-check-circle-fill"></i>
                                        ' . $_SESSION['success'] . '
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                </div>
                                ';
                    unset($_SESSION['success']);
                }

                if (isset($_SESSION['error'])) {
                    echo '
                                    <div class="container mt-3">
                                        <div class="alert alert-danger alert-dismissible fade show fw-semibold" role="alert" id="myAlert">
                                            <i class="bi bi-exclamation-triangle-fill"></i>
                                            ' . $_SESSION['error'] . '
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                    </div>
                                ';
                    unset($_SESSION['error']);
                }

                if (isset($_SESSION['successed'])) {
                    echo '
                                <div class="container mt-3">
                                    <div class="alert alert-success alert-dismissible fw-semibold" role="alert" id="myAlert">
                                        Product updated!
                                        <button class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                </div>
                            ';
                    unset($_SESSION['successed']);
                }

                if (isset($_SESSION['errored'])) {
                    echo '
                                    <div class="container mt-3">
                                        <div class="alert alert-danger alert-dismissible fw-semibold" role="alert" id="myAlert">
                                            Failed to updated!
                                            <button class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                    </div>
                                ';
                    unset($_SESSION['errored']);
                }

                if (isset($_SESSION['faildelete'])) {
                    echo '
                                <div class="container mt-3">
                                    <div class="alert alert-dismissible fw-semibold alert-danger" role="alert" id="myAlert">
                                        The product might currently in cart right now. Please try later.
                                        <button class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                </div>
                            ';
                    unset($_SESSION['faildelete']);
                }

                if (isset($_SESSION['delete'])) {
                    echo '
                                    <div class="container mt-3">
                                        <div class="alert alert-danger alert-dismissible fw-semibold" role="alert" id="myAlert">
                                            Delete product successfully!
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                    </div>
                                ';
                    unset($_SESSION['delete']);
                }
                ?>
                <div class="container-fluid mt-4">
                    <div class="col-md-12">
                        <div class="card inventory-card p-3 border-0">
                            <div>
                                <span class="fw-bolder fs-3">STOCK</span>
                                <span class="float-end"><a href="../insert_product.php" class="btn btn-success"><i class="fa-solid fa-plus"></i> </a></span>
                            </div>
                            <div class="container-fluid">
                                <table class="table table-borderless" id="stock">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="text-center text-secondary">#</th>
                                            <th class="text-center text-secondary" data-priority="1">ID</th>
                                            <th class="text-center text-secondary">IMAGE</th>
                                            <th class="text-center text-secondary" data-priority="2">NAME</th>
                                            <th class="text-center text-secondary" data-priority="3">STOCK</th>
                                            <th class="text-center text-secondary">PRICE</th>
                                            <th class="text-center text-secondary">COLOR</th>
                                            <th class="text-center text-secondary">STATUS</th>
                                            <th class="text-center text-secondary">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 1;
                                        $sqls = "SELECT * FROM product_tb, status_tb WHERE product_tb.status_id = status_tb.status_id";
                                        $query = mysqli_query($conn, $sqls);
                                        while ($row = mysqli_fetch_assoc($query)) {
                                        ?>
                                            <tr class="text-center">
                                                <td class="text-center text-secondary fw-bolder"> <?= $i++; ?> </td>
                                                <td class="text-center"> <?= $row['product_id'] ?> </td>
                                                <td class="text-center">
                                                    <img src="../function/upload/<?= $row['product_img'] ?>" width="100px" height="100px" class="img-fluid rounded">
                                                </td>
                                                <td class="text-center"> <?= $row['product_name'] ?> </td>
                                                <td class="text-center"> <?= $row['product_qty'] ?> </td>
                                                <td class="text-center">฿<?= number_format($row['product_price']) ?> </td>
                                                <td class="text-center"> <?= $row['color'] ?> </td>
                                                <td class="text-center">
                                                    <?php if ($row['status_id'] == 6) { ?>
                                                        <span class="rounded-pill bg-success-subtle p-2 text-success fw-semibold">Published</span>
                                                    <?php } else { ?>
                                                        <span class="rounded-pill bg-warning-subtle p-2 text-warning fw-semibold">Scheduled</span>
                                                    <?php } ?>
                                                </td>
                                                <td class="text-center">
                                                    <a href="../edit_product.php?id=<?= $row['product_id'] ?>" class="btn btn-primary mt-2"><i class="fa-solid fa-pencil"></i></a>
                                                    <a href="../function/delete_product.php?id=<?= $row['product_id'] ?>" class="btn btn-danger mt-2" onclick="return confirm('Confirm to delete?')"><i class="fa-regular fa-trash-can"></i></a>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

        </div>

    </div>
    <script>
        new DataTable('#stock', {
            responsive: true
        });

        setTimeout(() => {
            document.getElementById("myAlert").remove();
        }, 3000);
    </script>
</body>

</html>