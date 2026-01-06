<?php 
session_start();

// Kiểm tra quyền Admin
if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Quản lý bài viết Food Review</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/side-bar.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php 
      $key = "hhdsfs1263z";
      include "inc/side-nav.php"; 

      // SỬA LỖI ĐƯỜNG DẪN TẠI ĐÂY: Nạp các file Model đúng tên PostModel.php
      include_once("model/PostModel.php");
      include_once("model/CommentModel.php");
      include_once("model/CategoryModel.php");
      include_once("../db_conn.php");

      // Gọi hàm lấy dữ liệu
      $posts = getAllDeep($conn);
    ?>
               
     <div class="main-table">
        <h3 class="mb-3">Tất cả bài đánh giá ẩm thực 
            <a href="post-add.php" class="btn btn-success">Thêm mới</a>
        </h3>

        <?php if (isset($_GET['error'])) { ?>   
            <div class="alert alert-warning"><?=htmlspecialchars($_GET['error'])?></div>
        <?php } ?>

        <?php if (isset($_GET['success'])) { ?> 
            <div class="alert alert-success"><?=htmlspecialchars($_GET['success'])?></div>
        <?php } ?>

        <?php if ($posts != 0) { ?>
        <table class="table t1 table-bordered">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th>Ảnh</th>
              <th>Tiêu đề bài viết</th>
              <th>Danh mục</th>
              <th>Bình luận</th>
              <th>Yêu thích</th>
              <th>Hành động</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($posts as $post) {
                $category = getCategoryById($conn, $post['category_id']); 
            ?>
            <tr>
              <th scope="row"><?=$post['post_id'] ?></th>
              <td>
                  <img src="../upload/blogfood/<?=$post['cover_url']?>" width="80">
              </td>
              <td><a href="single_post.php?post_id=<?=$post['post_id'] ?>"><?=$post['post_title'] ?></a></td>
              <td><?=$category['category']?></td>
              <td><i class="fa fa-comment"></i> <?=CountByPostID($conn, $post['post_id'])?></td>
              <td><i class="fa fa-thumbs-up"></i> <?=likeCountByPostID($conn, $post['post_id'])?></td>
              <td>
                <a href="post-delete.php?post_id=<?=$post['post_id'] ?>" class="btn btn-danger btn-sm">Xóa</a>
                <a href="post-edit.php?post_id=<?=$post['post_id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                <?php if ($post['publish'] == 1) { ?>
                    <a href="post-publish.php?post_id=<?=$post['post_id'] ?>&publish=0" class="btn btn-secondary btn-sm">Ẩn</a>
                <?php } else { ?>
                    <a href="post-publish.php?post_id=<?=$post['post_id'] ?>&publish=1" class="btn btn-primary btn-sm">Hiện</a>
                <?php } ?>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
        <?php } else { ?>
            <div class="alert alert-warning">Chưa có bài review nào!</div>
        <?php } ?>
     </div>

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chatbot Toggle Button -->
    <div id="chatbot-toggle">
        <i class="fa fa-comments"></i>
    </div>

    <!-- Chatbot Container -->
    <div id="chatbot-container">
        <div id="chatbot-header">
            Bot Ẩm Thực 🍲
            <button id="chatbot-close">&times;</button>
        </div>
        <div id="chatbot-messages"></div>
        <div id="chatbot-input-area">
            <input type="text" id="chatbot-input" placeholder="Hỏi mình về món ngon nào...">
            <button id="chatbot-send">
                <i class="fa fa-paper-plane"></i>
            </button>
        </div>
    </div>

    <!-- Load Font Awesome, CSS & JS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/chatbot.css">
    <script src="js/chatbot.js"></script>
    </body>
</html>
<?php 
} else {
    header("Location: ../admin-login.php");
    exit;
} 
?>