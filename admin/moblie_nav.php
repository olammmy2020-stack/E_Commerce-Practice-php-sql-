<!-- Mobile Navbar -->
<nav class="navbar navbar-dark bg-dark d-lg-none w-100">

    <div class="container-fluid">

        <a href="#" class="navbar-brand fw-bold">
            AERON
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#mobileSidebar">

            <span class="navbar-toggler-icon"></span>

        </button>

    </div>

</nav>

<!-- Mobile Sidebar -->
<div class="offcanvas offcanvas-start text-bg-dark"
    tabindex="-1"
    id="mobileSidebar"
    style="width: 250px;">

    <div class="offcanvas-header">

        <h5 class="offcanvas-title fw-bold">AERON</h5>

        <button type="button"
            class="btn-close btn-close-white"
            data-bs-dismiss="offcanvas">
        </button>

    </div>

    <div class="offcanvas-body">

        <ul class="navbar-nav flex-column">

            <li class="nav-item">
                <a href="dashboard.php" class="nav-link text-white fw-semibold admin-nav">
                    Dashboard <i class="fa-solid fa-chart-column"></i>
                </a>
            </li>

            <li class="nav-item">
                <a href="inventory.php" class="nav-link text-white fw-semibold admin-nav">
                    Inventory <i class="fa-solid fa-suitcase"></i>
                </a>
            </li>

            <li class="nav-item">
                <a href="category.php" class="nav-link text-white fw-semibold admin-nav">
                    Categories <i class="fa-solid fa-layer-group"></i>
                </a>
            </li>

            <li class="nav-item">
                <a href="order.php" class="nav-link text-white fw-semibold admin-nav">
                    Orders <i class="fa-solid fa-table-list"></i>
                </a>
            </li>

            <li class="nav-item">
                <a href="user.php" class="nav-link text-white fw-semibold admin-nav">
                    Users <i class="fa-regular fa-circle-user"></i>
                </a>
            </li>

            <li class="nav-item">
                <a href="../index.php" class="nav-link text-white fw-semibold admin-nav">
                    Back to website <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </li>

        </ul>

    </div>

</div>