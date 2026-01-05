<?php 
session_start();

$logged = false;
$user_id = 0;

if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    $logged = true;
    $user_id = $_SESSION['user_id'];
}

/* ===== INCLUDE MODEL & DB ===== */
include_once("db_conn.php");
include_once("admin/model/PostModel.php");
include_once("admin/model/CommentModel.php");
include_once("admin/model/CategoryModel.php");

/* ===== TẢI DỮ LIỆU ===== */
$categories  = getAllCategories($conn);
// Sửa lỗi chính tả hàm thành get5Categories (đã sửa trong Model trước đó)
$categories5 = get5Categories($conn); 
$category    = 0;
$posts       = 0;

if (isset($_GET['category_id']) && is_numeric($_GET['category_id'])) {
    $cId = (int) $_GET['category_id'];
    $category = getCategoryById($conn, $cId);
    $posts = getAllPostsByCategory($conn, $cId);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= ($category != 0) ? "Chuyên mục: " . htmlspecialchars($category['category']) : "Tất cả chuyên mục"; ?>
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'inc/NavBar.php'; ?>

<div class="container mt-5">
    <h1 class="fs-3 mb-4 fw-bold text-danger">
        <?= ($category != 0) ? "Bài viết về '" . htmlspecialchars($category['category']) . "'" : "Khám phá danh mục món ăn"; ?>
    </h1>

    <section class="d-flex">

        <?php if (!isset($_GET['category_id'])) { ?>
            <main class="main-blog p-2">
                <div class="row">
                    <?php if ($categories != 0) {
                        foreach ($categories as $item) { ?>
                        <div class="col-md-4 mb-3">
                            <a href="category.php?category_id=<?= $item['id'] ?>" class="btn btn-outline-dark w-100 p-3 shadow-sm">
                                <i class="fa fa-folder-open"></i> <?= htmlspecialchars($item['category']) ?>
                            </a>
                        </div>
                    <?php }} ?>
                </div>
            </main>

        <?php } else { ?>

            <?php if ($posts != 0) { ?>
                <main class="main-blog">
                    <?php foreach ($posts as $post) { ?>
                        <div class="card main-blog-card mb-5 shadow-sm border-0">
                            <img src="upload/blog/<?= $post['cover_url'] ?>" class="card-img-top" alt="food image" style="height: 350px; object-fit: cover;">

                            <div class="card-body">
                                <h4 class="fw-bold"><?= htmlspecialchars($post['post_title']) ?></h4>

                                <?php
                                    $p = strip_tags($post['post_text']);
                                    $p = (strlen($p) > 200) ? substr($p, 0, 200) . "..." : $p;
                                ?>
                                <p class="text-muted"><?= $p ?></p>

                                <a href="blog-view.php?post_id=<?= $post['post_id'] ?>" class="btn btn-danger">Xem chi tiết</a>

                                <hr>

                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="react-btns">
                                        <?php
                                            $post_id = $post['post_id'];
                                            if ($logged) {
                                                $liked = isLikedByUserID($conn, $post_id, $user_id);
                                        ?>
                                            <i class="fa fa-thumbs-up like-btn <?= $liked ? 'text-danger' : '' ?>"
                                               style="cursor:pointer"
                                               post-id="<?= $post_id ?>"
                                               liked="<?= $liked ? 1 : 0 ?>"></i>
                                        <?php } else { ?>
                                            <i class="fa fa-thumbs-up"></i>
                                        <?php } ?>

                                        <span class="ms-1"><?= likeCountByPostID($conn, $post_id) ?></span> Likes

                                        <a href="blog-view.php?post_id=<?= $post_id ?>#comments" class="ms-3 text-decoration-none text-dark">
                                            <i class="fa fa-comment text-primary"></i>
                                            (<?= CountByPostID($conn, $post_id) ?>) Bình luận
                                        </a>
                                    </div>
                                    <small class="text-muted"><i class="fa fa-calendar"></i> <?= $post['crated_at'] ?></small>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </main>
            <?php } else { ?>
                <main class="main-blog p-2 w-100">
                    <div class="alert alert-warning text-center p-5">
                        <i class="fa fa-frown-o fa-3x"></i>
                        <h4 class="mt-3">Chưa có bài viết nào trong mục này.</h4>
                        <a href="index.php" class="btn btn-dark mt-2">Quay lại trang chủ</a>
                    </div>
                </main>
            <?php } 
        } ?>

        <aside class="aside-main ms-3">
            <div class="list-group category-aside shadow-sm">
                <a class="list-group-item active bg-danger border-danger fw-bold">Top chuyên mục</a>
                <?php if ($categories5 != 0) {
                    foreach ($categories5 as $item) { ?>
                    <a href="category.php?category_id=<?= $item['id'] ?>"
                       class="list-group-item list-group-item-action <?= (isset($cId) && $cId == $item['id']) ? 'bg-light fw-bold' : '' ?>">
                        <?= htmlspecialchars($item['category']) ?>
                    </a>
                <?php }} ?>
            </div>
        </aside>

    </section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script>
    $(document).ready(function(){
        $(".like-btn").click(function(){
            var post_id = $(this).attr('post-id');
            var liked = $(this).attr('liked');
            var $this = $(this);

            if (liked == 1) {
                $this.attr('liked', '0').removeClass('text-danger');
            } else {
                $this.attr('liked', '1').addClass('text-danger');
            }
            
            // Cập nhật số lượng like bằng AJAX
            $this.next().load("admin/like-unlike.php", {
                post_id: post_id
            });
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>