<?php
session_start();
include('../function/database.php');

if (isset($_POST['add'])) {
    $cate = $_POST['cate'];
    $sqls = "INSERT INTO cate_tb (cate_id, cate) VALUES (NULL, '$cate')";
    if (mysqli_query($conn, $sqls)) {
        $_SESSION['cate'] = "";

        header("Location: category.php");
        exit();
    }
}

try {
    if (isset($_REQUEST['id'])) {
        $id = $_REQUEST['id'];
        $sql = "DELETE FROM cate_tb WHERE cate_id = '$id'";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['delete'] = "";

            header("Location: category.php");
            exit;
        }
    }
} catch (mysqli_sql_exception) {
    $_SESSION['fail'] = "";

    header("Location: category.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
    <link href="../img/icon.png" type="image/png" rel="icon">
</head>

<body>
    <div class="d-flex min-vh-100">
        <?php include('admin_nav.php'); ?>
        <div class="admin-content flex-grow-1">
            <?php include('moblie_nav.php'); ?>
            <main class="container-fluid p-4">
                <h1 class="fw-bolder">CATEGORIES</h1>
                <hr>
                <?php
                $sql = "SELECT * FROM cate_tb ORDER BY cate_id ASC";
                $query = mysqli_query($conn, $sql);
                ?>
                <?php
                if (isset($_SESSION['cate'])) {
                    echo '
                        <div class="container-fluid mt-3">
                            <div class="alert alert-success alert-dismissible" role="alert" id="myAlert">
                                    Add category successfully.
                                <button class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    ';
                    unset($_SESSION['cate']);
                }

                if (isset($_SESSION['delete'])) {
                    echo '
                        <div class="container-fluid mt-3">
                            <div class="alert alert-success alert-dismissible" role="alert" id="myAlert">
                                    Delete category successfully.
                                <button class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    ';
                    unset($_SESSION['delete']);
                }

                if (isset($_SESSION['fail'])) {
                    echo '
                        <div class="container-fluid mt-3">
                            <div class="alert alert-danger alert-dismissible" role="alert" id="myAlert">
                                    This category is using. You cannot delete it right now.
                                <button class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    ';
                    unset($_SESSION['fail']);
                }
                ?>
                <form action="category.php" method="POST">
                    <div class="container-fluid cate-container bg-white p-3 rounded">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-10 col-10">
                                    <label for="cate" class="text-muted fw-semibold">Categories</label>
                                    <input type="text"
                                        class="form-control"
                                        name="cate"
                                        placeholder="Enter new categories">
                                </div>
                                <div class="col-md-2 mt-4 col-2 px-1">
                                    <button class="btn btn-success" name="add">Add</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="container-fluid cate-container bg-white p-3 rounded mt-4">
                    <div class="text-center">
                        <p class="text-secondary">**Click at the category you want to remove**</p>
                    </div>
                    <div class="row">
                        <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                            <div class="col-md-3">
                                <a href="category.php?id=<?= $row['cate_id'] ?>" class="text-decoration-none" onclick="return confirm('Confirm to delete')">
                                    <div class="card cate-card bg-gradient border-0 mt-2">
                                        <div class="d-flex justify-content-center mt-3 p-5">
                                            <h1 class="fw-bolder text-uppercase text-info font"><?= $row['cate'] ?></h1>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script>
        setTimeout(() => {
            document.getElementById("myAlert").remove();
        }, 3000)
    </script>
</body>

</html>