<?php 
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Comments</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/side-bar.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php 
   $key = "hhdsfs1263z";
   include "inc/side-nav.php";

   include_once("../db_conn.php");
   include_once("model/PostModel.php");
   include_once("model/CommentModel.php");

   $comments = getAllComment($conn);
?>

<div class="main-table">
    <h3 class="mb-3">All Comments</h3>

    <?php if (isset($_GET['error'])) { ?>   
    <div class="alert alert-warning">
        <?= htmlspecialchars($_GET['error']) ?>
    </div>
    <?php } ?>

    <?php if (isset($_GET['success'])) { ?> 
    <div class="alert alert-success">
        <?= htmlspecialchars($_GET['success']) ?>
    </div>
    <?php } ?>

    <?php if ($comments != 0) { ?>
    <table class="table t1 table-bordered">
      <thead>
        <tr>
          <th>#</th>
          <th>Post Title</th>
          <th>Comment</th>
          <th>User</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($comments as $comment) { ?>
        <tr>
          <th><?= $comment['comment_id'] ?></th>

          <td>
            <?php 
              // Lấy thông tin bài viết từ PostModel.php
              $p = getByIdDeep($conn, $comment['post_id']);
            ?>
            <a href="single_post.php?post_id=<?= $comment['post_id'] ?>">
              <?= ($p != 0) ? htmlspecialchars($p['post_title']) : "Post deleted"; ?>
            </a>
          </td>

          <td><?= htmlspecialchars($comment['comment']) ?></td>

          <td>
            <?php 
              // Lấy thông tin user từ PostModel.php (hoặc UserModel.php tùy bạn đặt)
              $u = getUserByID($conn, $comment['user_id']);
              echo ($u != 0) ? '@'.htmlspecialchars($u['username']) : "Unknown";
            ?>
          </td>

          <td>
            <a href="comment-delete.php?comment_id=<?= $comment['comment_id'] ?>" 
               class="btn btn-danger btn-sm">
               Delete
            </a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
    <?php } else { ?>
        <div class="alert alert-warning">No comments found!</div>
    <?php } ?>
</div>

<script>
   var navList = document.getElementById('navList').children;
   // Đảm bảo item(3) là menu Comments trong side-nav.php của bạn
   if(navList.item(3)) navList.item(3).classList.add("active");
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php 
} else {
   header("Location: ../admin-login.php");
   exit;
}
?>