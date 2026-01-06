<?php 
session_start();

// Kiểm tra quyền Admin
if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {
    $key = "hhdsfs1263z";
    $current_page = 'profile.php'; // Để highlight menu trong side-nav.php

    // Đường dẫn chính xác theo cấu trúc thư mục của bạn
    include_once("../db_conn.php");        // Ra ngoài admin/ để vào blogfood/db_conn.php
    include_once("model/Admin.php");       // Vào admin/model/Admin.php
    
    $admin = getByID($conn, $_SESSION['admin_id']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ sơ Quản trị viên | Food Review</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="../css/side-bar.css">
    <link rel="stylesheet" href="../css/style.css">

    <style>
        :root {
            --primary-teal: #127b8e;
            --accent-orange: #f39c12;
            --bg-light: #f8fafc;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
        }

        .main-content-area {
            padding: 30px;
            width: 100%;
        }

        .profile-card {
            background: #ffffff;
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .profile-header {
            background: linear-gradient(135deg, var(--primary-teal) 0%, #0e6271 100%);
            height: 120px;
            position: relative;
        }

        .profile-avatar-wrapper {
            position: absolute;
            bottom: -40px;
            left: 30px;
            padding: 5px;
            background: #fff;
            border-radius: 50%;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
        }

        .profile-info-basic {
            padding: 50px 30px 20px;
        }

        .card-title-custom {
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-label {
            font-weight: 600;
            color: #64748b;
            font-size: 0.9rem;
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary-teal);
            box-shadow: 0 0 0 4px rgba(18, 123, 142, 0.1);
        }

        .btn-save {
            background-color: var(--primary-teal);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            transition: 0.3s;
        }

        .btn-save:hover {
            background-color: #0e6271;
            transform: translateY(-2px);
            color: white;
        }

        .btn-password {
            background-color: #1e293b;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
        }

        .alert {
            border-radius: 12px;
            border: none;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <?php include "inc/side-nav.php"; ?>

    <div class="main-content-area">
        <div class="container-fluid">
            
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="fw-bold" style="color: #1e293b;">Hồ sơ cá nhân</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php" style="color: var(--primary-teal);">Admin</a></li>
                            <li class="breadcrumb-item active">Profile</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <?php if (isset($_GET['error']) || isset($_GET['perror'])) { ?>
                <div class="alert alert-danger shadow-sm mb-4">
                    <i class="fa fa-exclamation-triangle me-2"></i>
                    <?= htmlspecialchars($_GET['error'] ?? $_GET['perror']) ?>
                </div>
            <?php } ?>

            <?php if (isset($_GET['success']) || isset($_GET['psuccess'])) { ?>
                <div class="alert alert-success shadow-sm mb-4">
                    <i class="fa fa-check-circle me-2"></i>
                    <?= htmlspecialchars($_GET['success'] ?? $_GET['psuccess']) ?>
                </div>
            <?php } ?>

            <div class="row">
                <div class="col-lg-8">
                    <div class="profile-card">
                        <div class="profile-header">
                            <div class="profile-avatar-wrapper shadow-sm">
                                <img src="https://ui-avatars.com/api/?name=<?= $admin['username'] ?>&background=127b8e&color=fff&size=128" class="profile-avatar">
                            </div>
                        </div>
                        
                        <div class="profile-info-basic">
                            <h4 class="fw-bold mb-1"><?= $admin['first_name'] . ' ' . $admin['last_name'] ?></h4>
                            <p class="text-muted mb-4">@<?= htmlspecialchars($admin['username']) ?> • Quản trị viên</p>
                            
                            <hr class="mb-4" style="opacity: 0.1;">

                            <form action="controller/admin-edit.php" method="post">
                                <h5 class="card-title-custom"><i class="fa fa-id-card text-primary"></i> Sửa thông tin</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Họ (First name)</label>
                                        <input type="text" class="form-control" name="fname" value="<?= $admin['first_name'] ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Tên (Last name)</label>
                                        <input type="text" class="form-control" name="lname" value="<?= $admin['last_name'] ?>">
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Tên tài khoản</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fa fa-at text-muted"></i></span>
                                        <input type="text" class="form-control border-start-0" name="username" value="<?= $admin['username'] ?>">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-save">Cập nhật hồ sơ</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="profile-card p-4">
                        <h5 class="card-title-custom"><i class="fa fa-shield text-warning"></i> Bảo mật</h5>
                        <p class="small text-muted mb-4">Bạn nên sử dụng mật khẩu mạnh để bảo vệ tài khoản quản trị.</p>

                        <form action="controller/admin-edit-pass.php" method="post">
                            <div class="mb-3">
                                <label class="form-label">Mật khẩu hiện tại</label>
                                <input type="password" class="form-control" name="cpass" placeholder="••••••••">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mật khẩu mới</label>
                                <input type="password" class="form-control" name="new_pass" placeholder="Ít nhất 6 ký tự">
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Xác nhận mật khẩu</label>
                                <input type="password" class="form-control" name="cnew_pass" placeholder="••••••••">
                            </div>
                            <button type="submit" class="btn btn-password">Đổi mật khẩu</button>
                        </form>
                    </div>

                    <div class="p-3 rounded-4 mt-3" style="background: #e0f2f1; border: 1px solid #b2dfdb;">
                        <h6 class="fw-bold text-dark"><i class="fa fa-info-circle me-2"></i>Ghi chú</h6>
                        <p class="small text-muted mb-0">Việc thay đổi Tên tài khoản sẽ ảnh hưởng đến lần đăng nhập tiếp theo của bạn.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </section>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php 
} else {
    header("Location: ../admin-login.php");
    exit;
} 
?>