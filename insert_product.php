<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert product</title>
    <link href="img/icon.png" type="image/png" rel="icon">
</head>

<body>
    <?php include('nav.php'); ?>
    <section>
        <form action="function/add_product.php" method="POST" enctype="multipart/form-data">
            <div class="container mt-3 mb-3 p-2 shadow-aqua rounded col-11 col-md-4 p-3">
                <h1 class="text-center m-3">Insert Product</h1>
                <hr>
                <div class="row">

                    <img src="" height="200px" width="700px">
                    <div class="col-md-12 mt-2 text-center">
                        <input type="file"
                            class="form-control"
                            name="product_img"
                            required>
                    </div>

                    <div class="col-md-12 mt-2">
                        <label for="name" class="text-muted fw-semibold">Product Name</label>
                        <input type="text"
                            class="form-control"
                            id="name"
                            name="name"
                            required
                            placeholder="Enter Product Name">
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
                            required></textarea>
                        <hr>
                    </div>

                    <div class="col-md-12 mt-2">
                        <label for="qty" class="text-muted fw-semibold">Product Quantity</label>
                        <input type="number"
                            class="form-control"
                            id="qty"
                            name="qty"
                            required
                            placeholder="Enter Product Quantity">
                    </div>

                    <div class="col-md-12 mt-2">
                        <label for="price" class="text-muted fw-semibold">Product Price</label>
                        <input type="number"
                            class="form-control"
                            id="price"
                            name="price"
                            required
                            placeholder="Enter Product Price">
                    </div>

                    <div class="col-md-12 mt-2">
                        <label for="cate" class="text-muted fw-semibold">Category</label>
                        <select name="cate" id="cate" class="form-control" required>
                            <option value="">Select</option>
                            <option value="1">Lifestyle</option>
                            <option value="2">Sport</option>
                            <option value="3">Training</option>
                            <option value="4">Running</option>
                        </select>
                    </div>

                    <div class="col-md-12 mt-2">
                        <label for="date" class="text-muted fw-semibold">Schedule Date</label>
                        <input type="datetime-local"
                            class="form-control"
                            id="date"
                            name="date">
                    </div>

                    <div class="mt-2">
                        <label class="fw-semibold text-muted">Colors</label><br>
                        <input type="radio" class="btn-check" name="color" id="White" autocomplete="off" value="White">
                        <label for="White" class="btn btn-outline-dark">White</label>
                        <input type="radio" class="btn-check" name="color" id="Black" autocomplete="off" value="Black">
                        <label for="Black" class="btn btn-outline-dark">Black</label>
                    </div>


                    <div class="text-center">
                        <button class="btn btn-dark mt-2">
                            Insert
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </section>
    <?php include('footer.php'); ?>
</body>

</html>