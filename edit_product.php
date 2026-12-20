<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit product</title>
    <link href="img/icon.png" type="image/png" rel="icon">
</head>

<body>
    <?php
    include('nav.php');
    include('function/database.php');

    $sql = "SELECT * FROM product_tb,cate_tb WHERE product_tb.cate_id = cate_tb.cate_id AND product_tb.product_id = " . $_REQUEST['id'];
    $query = $conn->query($sql);
    $row = $query->fetch_assoc();
    ?>
    <section>
        <form action="function/update_product.php" method="POST" enctype="multipart/form-data">
            <div class="container mt-3 mb-3 p-2 shadow-aqua rounded col-11 col-md-4 p-3">
                <h1 class="text-center m-3">Edit Product</h1>
                <hr>
                <div class="row">

                    <input type="hidden" value="<?= $row['product_id'] ?>" name="id">
                    <img src="function/upload/<?= $row['product_img'] ?>" height="200px" width="700px" class="img-fluid">
                    <div class="col-md-12 mt-2 text-center">
                        <input type="file"
                            class="form-control"
                            name="product_img">
                    </div>

                    <div class="col-md-12 mt-2">
                        <label for="name" class="text-muted fw-semibold">Product Name</label>
                        <input type="text"
                            class="form-control"
                            id="name"
                            name="name"
                            required
                            value="<?= $row['product_name'] ?>">
                    </div>

                    <div class="d-flex mt-2">
                        <hr class="flex-grow-1">
                        <label class="text-muted fw-semibold px-3" required>Product Detail</label>
                        <hr class="flex-grow-1">
                    </div>
                    <div class="col-md-12 mt-2">
                        <textarea type="text"
                            class="form-control"
                            id="des"
                            name="des"
                            required><?= $row['product_des'] ?></textarea>
                        <hr>
                    </div>

                    <div class="col-md-12 mt-2">
                        <label for="qty" class="text-muted fw-semibold">Product Quantity</label>
                        <input type="number"
                            class="form-control"
                            id="qty"
                            name="qty"
                            required
                            value="<?= $row['product_qty'] ?>">
                    </div>

                    <div class="col-md-12 mt-2">
                        <label for="price" class="text-muted fw-semibold">Product Price</label>
                        <input type="number"
                            class="form-control"
                            id="price"
                            name="price"
                            required
                            value="<?= $row['product_price'] ?>">
                    </div>

                    <div class="col-md-12 mt-2">
                        <label for="cate" class="text-muted fw-semibold">Category</label>
                        <select name="cate" id="cate" class="form-control" required>
                            <option value="<?= $row['cate_id'] ?>"><?= $row['cate'] ?></option>
                            <option value="1">Lifestyle</option>
                            <option value="2">Sport</option>
                            <option value="3">Training</option>
                            <option value="4">Running</option>
                        </select>
                    </div>

                    <div class="mt-2">
                        <label class="fw-semibold text-muted">Colors</label><br>
                        <input type="radio" class="btn-check" autocomplete="on" value="<?= $row['color'] ?>" readonly>
                        <label for="1" class="btn btn-outline-dark"><?= $row['color'] ?></label>
                    </div>

                    <div class="text-center">
                        <button class="btn btn-dark mt-2">
                            Update
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </section>
    <?php include('footer.php'); ?>
</body>

</html>