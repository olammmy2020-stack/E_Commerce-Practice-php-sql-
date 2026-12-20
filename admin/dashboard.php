<?php @session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>
    <link href="../img/icon.png" type="image/png" rel="icon">

</head>

<body>

    <?php
    include('../function/database.php');

    $sql_sale = "SELECT SUM(order_price) as total_price FROM order_tb";
    $query_sale = $conn->query($sql_sale);
    $sale = $query_sale->fetch_assoc();

    $total_price = $sale['total_price'];

    $sql_order = "SELECT COUNT(*) as total_order FROM order_tb";
    $query_order = $conn->query($sql_order);
    $order = $query_order->fetch_assoc();

    $total_order = $order['total_order'];

    $sql_user = "SELECT COUNT(*) as total_user FROM user_tb";
    $query_user = $conn->query($sql_user);
    $user = $query_user->fetch_assoc();

    $total_user = $user['total_user'];

    $sql_pend = "SELECT COUNT(*) as total_nofi FROM nofi_tb WHERE status_id = 3 ";
    $query_pend = $conn->query($sql_pend);
    $pend = $query_pend->fetch_assoc();

    $total_pend = $pend['total_nofi'];
    ?>

    <div class="d-flex min-vh-100">

        <?php include('admin_nav.php'); ?>

        <div class="admin-content flex-grow-1">

            <?php include('moblie_nav.php'); ?>

            <main class="container-fluid p-4">

                <h1 class="fw-bolder">DASHBOARD</h1>

                <hr>

                <div class="container">
                    <div class="row g-2">

                        <div class="col-md-3 col-12">
                            <div class="card border-0 p-2 dashboard">
                                <span class="fs-6">TOTAL SALES</span>
                                <span class="fs-1 text-success"><?= number_format($total_price) ?></span>
                                <span class="text-secondary fs-5 fw-normal"><i class="fa-solid fa-baht-sign"></i></span>
                            </div>
                        </div>

                        <div class="col-md-3 col-12">
                            <div class="card border-0  p-2 dashboard">
                                <span class="fs-6">TOTAL ORDERS</span>
                                <span class="fs-1 text-white"><?= number_format($total_order) ?></span>
                                <span class="text-secondary fs-5 fw-semibold">Orders</i></span>
                            </div>
                        </div>

                        <div class="col-md-3 col-12">
                            <div class="card border-0  p-2 dashboard">
                                <span class="fs-6">TOTAL USERS</span>
                                <span class="fs-1 text-white"><?= number_format($total_user) ?></span>
                                <span class="text-secondary fs-5 fw-normal"><i class="fa-solid fa-circle-user"></i></span>
                            </div>
                        </div>

                        <div class="col-md-3 col-12">
                            <div class="card border-0  p-2 dashboard">
                                <span class="fs-6">NOFICATIONS UNREAD</span>
                                <span class="fs-1 text-danger"><?= number_format($total_pend) ?></span>
                                <span class="text-secondary fs-5 fw-semibold"><i class="fa-solid fa-bell"></i></span>
                            </div>
                        </div>

                    </div>
                    <div class="container-fluid mt-4">
                        <div class="col-lg-12">
                            <div class="chart-container">
                                <h5 class="chart-title">
                                    Sales Overview
                                </h5>

                                <div class="chart-wrapper">
                                    <canvas id="line"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="container-fluid mt-4">
                        <div class="row g-4">

                            <!-- Bar Chart -->
                            <div class="col-lg-7">
                                <div class="chart-container">

                                    <h5 class="chart-title">
                                        Top Sales Products
                                    </h5>

                                    <div class="chart-wrapper">
                                        <canvas id="bar"></canvas>
                                    </div>

                                </div>
                            </div>

                            <!-- Pie Chart -->
                            <div class="col-lg-5">
                                <div class="chart-container">

                                    <h5 class="chart-title">
                                        Sales Distribution
                                    </h5>

                                    <div class="chart-wrapper">
                                        <canvas id="pie"></canvas>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </main>

        </div>

    </div>

    <script src="../js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Bar Chart
        const bar = document.getElementById('bar');

        new Chart(bar, {
            type: 'bar',

            data: {
                labels: ['LIFESTYLE', 'RUNNING', 'SPORT', 'TRAINING'],

                datasets: [{
                    label: 'Sales',
                    data: [12, 19, 3, 20],

                    backgroundColor: 'rgba(54, 162, 235, 0.65)',
                    borderColor: 'rgb(54, 162, 235)',
                    borderWidth: 1,
                    borderRadius: 5,
                    barPercentage: 0.65
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'top',
                        align: 'center'
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.07)'
                        }
                    },

                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });


        // Pie Chart
        const pie = document.getElementById('pie');

        new Chart(pie, {
            type: 'doughnut',

            data: {
                labels: ['Processing', 'Pending', 'Completed'],

                datasets: [{
                    label: 'Sales',
                    data: [12, 19, 3],

                    backgroundColor: [
                        '#36A2EB',
                        '#fff763',
                        '#56ff97'
                    ],

                    borderWidth: 2,
                    borderColor: '#fff',
                    hoverOffset: 8
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',

                plugins: {
                    legend: {
                        position: 'top',
                        align: 'center'
                    }
                }
            }
        });

        const line = document.getElementById('line');

        new Chart(line, {
            type: 'line',

            data: {
                labels: ['January', 'Febuary', 'March', 'April', 'May', 'June'],

                datasets: [{
                    label: 'Sales',
                    data: [12, 19, 3, 5, 2, 3],

                    backgroundColor: [
                        '#36A2EB'
                    ],

                    borderWidth: 2,
                    borderColor: '#00b3ff',
                    hoverOffset: 8
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',

                plugins: {
                    legend: {
                        position: 'top',
                        align: 'center'
                    }
                }
            }
        });
    </script>
</body>

</html>