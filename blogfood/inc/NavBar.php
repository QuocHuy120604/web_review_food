<nav class="navbar navbar-expand-lg bg-white sticky-top shadow-sm py-2">
    <div class="container">
        
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <b class="fs-3" style="letter-spacing: -1px;">FOOD<span style="color: #FF4757;">REVIEW</span></b>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link px-3 fw-medium" href="index.php">Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 fw-medium" href="category.php">Danh mục</a>
                </li>
            </ul>

            <form class="d-flex me-3" role="search" method="GET" action="index.php">
                <div class="input-group">
                    <input type="search" name="search" class="form-control border-end-0 rounded-start-pill ps-3" placeholder="Tìm món ăn..." aria-label="Search" style="background: #f8f9fa;">
                    <button class="btn border-start-0 rounded-end-pill" type="submit" style="background: #f8f9fa; border: 1px solid #dee2e6;">
                        <i class="fa fa-search text-muted"></i>
                    </button>
                </div>
            </form>

            <ul class="navbar-nav">
                <?php if ($logged) { ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle btn btn-light rounded-pill px-3 d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-user-circle fs-5"></i> 
                            <strong><?=htmlspecialchars($_SESSION['username'])?></strong>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 p-2" style="border-radius: 12px;">
                            <li><a class="dropdown-item rounded-2 py-2" href="admin/profile.php"><i class="fa fa-id-card-o me-2"></i>Hồ sơ cá nhân</a></li>
                            
                            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){ ?>
                                <li><a class="dropdown-item rounded-2 py-2 text-primary" href="admin/index.php"><i class="fa fa-dashboard me-2"></i>Trang quản trị</a></li>
                            <?php } ?>
                            
                            <li><hr class="dropdown-divider opacity-50"></li>
                            <li><a class="dropdown-item rounded-2 py-2 text-danger" href="logout.php"><i class="fa fa-sign-out me-2"></i>Đăng xuất</a></li>
                        </ul>
                    </li>
                <?php } else { ?>
                    <li class="nav-item">
                        <a class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold" href="login.php" style="background-color: #FF4757; border: none;">Đăng nhập</a>
                    </li>
                <?php } ?>
            </ul>

        </div>
    </div>
</nav>

<style>
    /* Làm đẹp nhẹ cho navbar */
    .nav-link:hover { color: #FF4757 !important; }
    .dropdown-item:active { background-color: #FF4757; }
    .navbar { border-bottom: 1px solid #eee; }
</style>