<?php 
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {
    $key = "hhdsfs1263z";
    $current_page = 'Users.php'; // Xác định trang hiện tại cho Sidebar
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Thực khách | Food Review</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/side-bar.css">
    <style>
        :root { --food-orange: #f39c12; --primary-teal: #127b8e; }
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        
        .content-wrapper { padding: 25px; }
        .content-card { 
            background: #fff; 
            border-radius: 15px; 
            border: none; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.03); 
        }
        .food-title { 
            border-left: 5px solid var(--food-orange); 
            padding-left: 15px; 
            font-weight: 700;
            color: #1e293b;
        }
        .user-avatar { 
            width: 40px; height: 40px; 
            border-radius: 50%; 
            object-fit: cover; 
            border: 2px solid #f1f5f9;
        }
        .username-badge { 
            background: #e0f2f1; color: var(--primary-teal); 
            padding: 4px 12px; border-radius: 6px; 
            font-size: 0.8rem; font-weight: 600; 
        }
        .table thead th {
            background: #f8fafc;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: #64748b;
            border: none;
        }
        .btn-add {
            background: var(--food-orange);
            color: white;
            border-radius: 10px;
            padding: 10px 20px;
            transition: 0.3s;
        }
        .btn-add:hover { background: #d35400; color: white; transform: translateY(-2px); }
        .stat-icon {
            width: 40px; height: 40px;
            background: #fff3e0;
            color: var(--food-orange);
            display: flex; align-items: center; justify-content: center;
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <?php 
      include "inc/side-nav.php"; 
      include_once("model/User.php");
      include_once("../db_conn.php");
      $users = getAllUsers($conn);
    ?>
               
    <div class="content-wrapper">
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="food-title">THỰC KHÁCH</h3>
                    <a href="../signup.php" class="btn btn-add shadow-sm fw-bold">
                        <i class="fa fa-plus me-2"></i>Thêm mới
                    </a>
                </div>

                <div class="content-card">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4 py-3">ID</th>
                                    <th class="py-3">Thông tin thực khách</th>
                                    <th class="py-3">Tài khoản</th>
                                    <th class="text-center py-3">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($users != 0) { 
                                    foreach ($users as $user) { ?>
                                <tr>
                                    <td class="ps-4 text-muted">#<?=$user['id']?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="../img/user_default.png" class="user-avatar shadow-sm">
                                            <span class="ms-3 fw-semibold text-dark"><?=$user['firstname']?></span>
                                        </div>
                                    </td>
                                    <td><span class="username-badge">@<?=$user['username']?></span></td>
                                    <td class="text-center">
                                        <a href="user-delete.php?user_id=<?=$user['id']?>" 
                                           class="btn btn-sm btn-outline-danger border-0"
                                           onclick="return confirm('Bạn có chắc muốn xóa thực khách này?')">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php } } else { ?>
                                    <tr><td colspan="4" class="text-center py-5 text-muted">Chưa có thực khách nào.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="content-card p-4 mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="fw-bold m-0">Thống kê</h5>
                        <div class="stat-icon"><i class="fa fa-bar-chart"></i></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted">Tổng thực khách</span>
                        <span class="badge bg-dark px-3 py-2 rounded-pill"><?= ($users != 0) ? count($users) : 0 ?></span>
                    </div>
                    <hr class="opacity-10">
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted">Đang trực tuyến</span>
                        <span class="text-success fw-bold"><i class="fa fa-circle me-1 small"></i> 2</span>
                    </div>
                </div>

                <div class="content-card p-4 mb-4">
                    <h5 class="fw-bold mb-4"><i class="fa fa-trophy text-warning me-2"></i>Top Reviewers</h5>
                    <div class="d-flex align-items-center mb-3">
                        <img src="../img/user_default.png" class="user-avatar me-3">
                        <div>
                            <div class="fw-bold text-dark">Nguyễn Văn A</div>
                            <small class="text-muted">15 Reviews đã đăng</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <img src="../img/user_default.png" class="user-avatar me-3">
                        <div>
                            <div class="fw-bold text-dark">Trần Thị B</div>
                            <small class="text-muted">12 Reviews đã đăng</small>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-4" style="background: linear-gradient(135deg, #fff8e1 0%, #fffde7 100%); border: 1px dashed #ffd54f;">
                    <h6 class="fw-bold text-warning-emphasis"><i class="fa fa-lightbulb-o me-2"></i>Mẹo quản trị</h6>
                    <p class="small text-muted mb-0">Bạn có thể click vào ảnh đại diện của thực khách để kiểm tra các bình luận vi phạm tiêu chuẩn cộng đồng.</p>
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