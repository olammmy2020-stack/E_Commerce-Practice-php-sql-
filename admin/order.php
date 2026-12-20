<?php
include('../function/database.php');

if (isset($_REQUEST['id']) && $_REQUEST['s']) {

    $id = $_REQUEST['id'];
    $s = $_REQUEST['s'];

    $sql_status = "UPDATE shipping_des SET status_id = '$s' WHERE shipping_id = '$id'";
    mysqli_query($conn, $sql_status);

    header("location: order.php");
    exit;
}

$sql_complete = "SELECT COUNT(*) as total_complete FROM shipping_des WHERE status_id = 2";
$query_complete = mysqli_query($conn, $sql_complete);
$complete = mysqli_fetch_assoc($query_complete);

$sql_pending = "SELECT COUNT(*) as total_pending FROM shipping_des WHERE status_id = 1";
$query_pending = mysqli_query($conn, $sql_pending);
$pending = mysqli_fetch_assoc($query_pending);

$completed = $complete['total_complete'];
$pendings = $pending['total_pending'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ORDERS</title>
    <link href="../img/icon.png" type="image/png" rel="icon">
    <link href="https://cdn.datatables.net/v/bs5/dt-3.1.8/r-4.1.1/sb-2.1.1/datatables.min.css" rel="stylesheet" integrity="sha384-5LphB41z5Qo7VCrgBYOYt7Zb89vh88sQO+ETB6h7ikWYR6F4RjjrV+YZ/QkRlPQB" crossorigin="anonymous">
    <script src="https://cdn.datatables.net/v/bs5/dt-3.1.8/r-4.1.1/sb-2.1.1/datatables.min.js" integrity="sha384-1aqpMc3KV3WgYfcUotC9gUGli1A5bbhWD/JVkCsQl4zuwl4Fl5IJvqQxWmbwr6Uz" crossorigin="anonymous"></script>
</head>

<body>
    <div class="d-flex min-vh-100">
        <?php include('admin_nav.php'); ?>
        <div class="admin-content flex-grow-1">
            <?php include('moblie_nav.php'); ?>
            <main class="container-fluid p-3">
                <h1 class="fw-bolder">ORDER</h1>
                <hr>
                <div class="container-fluid">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-aqua p-3 bg-success-subtle completed">
                                <span class="fs-6 fw-bolder text-success">COMPLETED</span>
                                <span class="fs-1 fw-bolder text-success"><?= $completed ?></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-aqua p-3 bg-warning-subtle pending">
                                <span class="fs-6 fw-bolder text-warning">PENDING</span>
                                <span class="fs-1 fw-bolder text-warning"><?= $pendings ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="container-fluid mt-4 bg-white rounded p-2 shadow-aqua">
                    <table class="table table-borderless" id="order">
                        <thead>
                            <tr>
                                <th class="text-center text-secondary" data-priority="1">#</th>
                                <th class="text-center text-secondary" data-priority="2">ORDER ID</th>
                                <th class="text-center text-secondary" data-priority="3">DATE</th>
                                <th class="text-center text-secondary">ITEMS</th>
                                <th class="text-center text-secondary">PRICE</th>
                                <th class="text-center text-secondary">PAID</th>
                                <th class="text-center text-secondary">ADDRESS</th>
                                <th class="text-center text-secondary" data-priority="4">STATUS</th>
                                <th class="text-center text-secondary">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $sql = "SELECT 
                                        sd.*,
                                        o.*,
                                        shipping_status.status AS shipping_status,
                                        order_status.status AS order_status
                                    FROM shipping_des AS sd
                                    INNER JOIN order_tb AS o
                                        ON sd.order_id = o.order_id
                                    INNER JOIN status_tb AS shipping_status
                                        ON sd.status_id = shipping_status.status_id
                                    INNER JOIN status_tb AS order_status
                                        ON o.status_id = order_status.status_id";
                            $query = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_assoc($query)) {
                            ?>
                                <tr>
                                    <td class="text-center text-secondary fw-bolder"> <?= $i++; ?> </td>
                                    <td class="text-center"> <?= $row['order_id'] ?> </td>
                                    <td class="text-center"> <?= $row['date'] ?> </td>
                                    <td class="text-center"> <?= $row['qty'] ?> </td>
                                    <td class="text-center"> <?= number_format($row['qty']); ?> </td>
                                    <td class="text-center">
                                        <?php if ($row['order_status'] == 1) { ?>
                                            <p class="text-danger"><i class="fa-solid fa-xmark bg-danger-subtle p-2 rounded-circle"></i></p>
                                        <?php } else { ?>
                                            <p class="text-success"><i class="fa-solid fa-check bg-success-subtle p-2 rounded-circle"></i></p>
                                        <?php } ?>
                                    </td>
                                    <td class="text-center"> <?= $row['address'] ?> </td>
                                    <td class="text-center">
                                        <?php if ($row['shipping_status'] === "Pending") { ?>
                                            <p class="text-warning bg-warning-subtle p-1 fw-semibold rounded-pill">Pending</p>
                                        <?php } else { ?>
                                            <p class="text-success bg-success-subtle p-1 fw-semibold rounded-pill">Completed</p>
                                        <?php } ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($row['shipping_status'] === "Completed") { ?>
                                            <a href="order.php?id=<?= $row['shipping_id'] ?>&s=1" class="btn text-white btn-warning fw-semibold rounded-pill">Pending</a>
                                        <?php } else { ?>
                                            <a href="order.php?id=<?= $row['shipping_id'] ?>&s=2" class="btn text-white btn-success fw-semibold rounded-pill">Completed</a>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
    <script>
        new DataTable('#order', {
            responsive: true
        });
    </script>
</body>

</html>