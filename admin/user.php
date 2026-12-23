<?php
include('../function/database.php');

if (isset($_REQUEST['id']) && $_REQUEST['s']) {
    $id = $_REQUEST['id'];
    $s = $_REQUEST['s'];

    $sql_status = "UPDATE user_tb SET status_id = '$s' WHERE user_id = '$id'";
    mysqli_query($conn, $sql_status);

    header("location: user.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>USERS</title>
    <link href="../img/icon.png" type="image/png" rel="icon">
    <link href="https://cdn.datatables.net/v/bs5/dt-3.1.8/r-4.1.1/sb-2.1.1/datatables.min.css" rel="stylesheet" integrity="sha384-5LphB41z5Qo7VCrgBYOYt7Zb89vh88sQO+ETB6h7ikWYR6F4RjjrV+YZ/QkRlPQB" crossorigin="anonymous">
    <script src="https://cdn.datatables.net/v/bs5/dt-3.1.8/r-4.1.1/sb-2.1.1/datatables.min.js" integrity="sha384-1aqpMc3KV3WgYfcUotC9gUGli1A5bbhWD/JVkCsQl4zuwl4Fl5IJvqQxWmbwr6Uz" crossorigin="anonymous"></script>
</head>
</head>

<body>
    <?php
    $sql = "SELECT * FROM user_tb";
    $query = mysqli_query($conn, $sql);

    $sql_active = "SELECT COUNT(*) AS active FROM user_tb WHERE status_id = 7";
    $query_active = mysqli_query($conn, $sql_active);
    $active = mysqli_fetch_assoc($query_active);

    $sql_ban = "SELECT COUNT(*) AS ban FROM user_tb WHERE status_id = 8";
    $query_ban = mysqli_query($conn, $sql_ban);
    $ban = mysqli_fetch_assoc($query_ban);

    $user_active = $active['active'];
    $user_ban = $ban['ban'];
    ?>
    <div class="d-flex min-vh-100">
        <?php include('admin_nav.php'); ?>
        <div class="admin-content flex-grow-1">
            <?php include('moblie_nav.php'); ?>
            <div class="container-fluid p-3">
                <h1 class="fw-bolder">USERS</h1>
                <hr>
                <div class="container-fluid">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <div class="card border-0 p-3 bg-success-subtle actives">
                                <span class="fs-6 fw-bolder text-success">ACTIVE USERS</span>
                                <span class="fs-1 fw-bolder text-success"><?= $user_active ?></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 p-3 bg-danger-subtle ban">
                                <span class="fs-6 fw-bolder text-danger">BANNED USERS</span>
                                <span class="fs-1 fw-bolder text-danger"><?= $user_ban ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container-fluid bg-white shadow-aqua rounded p-3 mt-4">
                    <table class="table table-borderless" id="user">
                        <thead>
                            <tr>
                                <th class="text-center text-secondary">#</th>
                                <th class="text-center text-secondary">ID</th>
                                <th class="text-center text-secondary">NAME</th>
                                <th class="text-center text-secondary">IMAGE</th>
                                <th class="text-center text-secondary">EMAIL</th>
                                <th class="text-center text-secondary">ADDRESS</th>
                                <th class="text-center text-secondary">PHONE</th>
                                <th class="text-center text-secondary">STATUS</th>
                                <th class="text-center text-secondary">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            while ($row = mysqli_fetch_assoc($query)) {
                            ?>
                                <tr>
                                    <td class="text-center text-secondary fw-bolder"> <?= $i++; ?> </td>
                                    <td class="text-center"> <?= $row['user_id'] ?> </td>
                                    <td class="text-center"> <?= $row['user_name'] ?> </td>
                                    <td class="text-center">
                                        <img src="../function/upload/<?= $row['user_img'] ?>" height="75px" width="75px" class="rounded-circle image-user">
                                    </td>
                                    <td class="text-center"> <?= $row['user_email'] ?> </td>
                                    <td class="text-center"> <?= $row['user_address'] ?> </td>
                                    <td class="text-center"> <?= $row['user_phone'] ?> </td>
                                    <td class="text-center">
                                        <?php if ($row['status_id'] == 7) { ?>
                                            <span class="text-success"><i class="fa-solid fa-circle"></i></span>
                                        <?php } else { ?>
                                            <span class="text-danger"><i class="fa-solid fa-circle"></i></span>
                                        <?php } ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($row['status_id'] == 7) { ?>
                                            <a href="user.php?id=<?= $row['user_id'] ?>&s=8" class="btn btn-danger fw-semibold" onclick="return confirm('Confirm to ban?')">BAN</a>
                                        <?php } else { ?>
                                            <a href="user.php?id=<?= $row['user_id'] ?>&s=7" class="btn btn-success fw-semibold">ACTIVE</a>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>
        new DataTable('#user', {
            responsive: true
        })
    </script>
</body>

</html>