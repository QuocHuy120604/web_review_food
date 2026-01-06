<?php 
session_start();

// Kiểm tra quyền Admin
if (isset($_SESSION['admin_id']) && isset($_SESSION['username']) && isset($_GET['post_id'])) {
    $post_id = $_GET['post_id'];
     
    // Thư mục model nằm ngay trong admin -> gọi trực tiếp model/
    // Tên file phải khớp chính xác: PostModel.php và CategoryModel.php
    include_once("../db_conn.php");
    include_once("model/PostModel.php");
    include_once("model/CategoryModel.php"); 

    // Lấy dữ liệu bài viết (dùng Deep để xem được cả bài đang ẩn)
    $post = getByIdDeep($conn, $post_id);

    // Kiểm tra nếu bài viết tồn tại mới lấy Category
    if ($post != 0) {
        $category = getCategoryById($conn, $post['category_id']); 
    } else {
        header("Location: Post.php");
        exit;
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - <?= htmlspecialchars($post['post_title']) ?> </title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/side-bar.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php 
      $key = "hhdsfs1263z";
      include "inc/side-nav.php";
    ?>
               
    <div class="main-table">
        <div class="mb-3">
            <a href="Post.php" class="btn btn-secondary btn-sm">
                <i class="fa fa-arrow-left"></i> Back to Posts
            </a>
            <a href="post-edit.php?post_id=<?=$post['post_id']?>" class="btn btn-warning btn-sm">
                <i class="fa fa-pencil"></i> Edit Post
            </a>
        </div>

        <div class="card main-blogfood-card mb-5 shadow-sm">
            <img src="../upload/blogfood/<?=$post['cover_url'] ?>" class="card-img-top" alt="Cover Image" style="max-height: 500px; object-fit: cover;">
            
            <div class="card-body">
                <h1 class="card-title fw-bold mb-4"><?= htmlspecialchars($post['post_title']) ?></h1>
                
                <div class="post-content mb-4">
                    <?= $post['post_text'] ?>
                </div>

                <hr>
                
                <div class="card-text d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-info text-dark p-2">
                            Category: <?= ($category != 0) ? htmlspecialchars($category['category']) : "Uncategorized" ?>
                        </span>
                        <span class="ms-2 badge <?= ($post['publish'] == 1) ? 'bg-success' : 'bg-secondary' ?>">
                            Status: <?= ($post['publish'] == 1) ? 'Published' : 'Draft' ?>
                        </span>
                    </div>
                    <small class="text-muted">
                        <i class="fa fa-calendar"></i> Posted on: <?= $post['crated_at'] ?>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Active menu bài viết
        var navList = document.getElementById('navList').children;
        if(navList.item(1)) navList.item(1).classList.add("active");
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php 
} else {
    // Nếu không phải admin hoặc không có post_id, quay về trang login
    header("Location: ../admin-login.php");
    exit;
} 
?>