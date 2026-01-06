<?php 
session_start();
$logged = false;
if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    $logged = true;
    $user_id = $_SESSION['user_id'];
}

$notFound = 0;

include_once("db_conn.php");
include_once("admin/model/PostModel.php");
include_once("admin/model/CommentModel.php");
include_once("admin/model/CategoryModel.php");

// Xử lý lấy bài viết
if(isset($_GET['search'])){
    $key = $_GET['search'];
    // Giữ nguyên 'serach' theo PostModel.php của bạn
    $posts = serach($conn, $key); 
    if ($posts == 0) $notFound = 1;
} else {
    $posts = getAll($conn);
}

// Lấy danh mục - Sửa lỗi chính tả thành get5Categories
$categories = get5Categories($conn); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Ẩm Thực - Trang Chủ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'inc/NavBar.php'; ?>

<div class="container mt-4 food-layout">

    <div class="category-bar mb-4 text-center">
        <a href="index.php" class="btn btn-outline-danger me-2 <?= !isset($_GET['category_id']) ? 'active' : '' ?>">
            <i class="fa fa-cutlery"></i> Tất cả
        </a>
        <?php if ($categories != 0) { 
            foreach ($categories as $category) { ?>
            <a href="category.php?category_id=<?=$category['id']?>" class="btn btn-outline-secondary me-2">
                <?=$category['category']?>
            </a>
        <?php } } ?>
    </div>

    <?php if ($posts != 0) { ?>
        
        <?php if(isset($_GET['search'])){ ?>
            <h4 class="mb-4">Kết quả cho: <b><?=htmlspecialchars($_GET['search'])?></b></h4>
        <?php } ?>

        <div class="row">
            <?php foreach ($posts as $post) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card food-card h-100 shadow-sm">
                        <img src="upload/blogfood/<?=$post['cover_url']?>" class="card-img-top" alt="food" style="height: 200px; object-fit: cover;">
                        
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-truncate"><?=$post['post_title']?></h5>

                            <?php 
                                $p = strip_tags($post['post_text']); 
                                if (strlen($p) > 100) {
                                    $p = substr($p, 0, 100) . "...";
                                }
                            ?>
                            <p class="card-text text-muted small"><?=$p?></p>

                            <a href="blogfood-view.php?post_id=<?=$post['post_id']?>" class="btn btn-danger btn-sm w-100 mb-3">Xem chi tiết</a>

                            <div class="d-flex justify-content-between align-items-center border-top pt-2">
                                <div class="likes-area">
                                    <?php 
                                        $post_id = $post['post_id'];
                                        $liked = false;
                                        if ($logged) {
                                            $liked = isLikedByUserID($conn, $post_id, $user_id);
                                        }
                                    ?>
                                    
                                    <?php if($logged && $liked){ ?>
                                        <i class="fa fa-heart like-btn text-danger" style="cursor:pointer" post-id="<?=$post_id?>" liked="1"></i>
                                    <?php } else { ?>
                                        <i class="fa fa-heart-o like-btn" style="cursor:pointer" post-id="<?=$post_id?>" liked="0"></i>
                                    <?php } ?>
                                    
                                    <span class="ms-1"><?=likeCountByPostID($conn, $post_id)?></span>
                                </div>

                                <div class="comments-area text-muted small">
                                    <i class="fa fa-comment-o"></i> <?=CountByPostID($conn, $post_id)?>
                                </div>
                                
                                <small class="text-muted" style="font-size: 0.7rem;"><?=$post['created_at']?></small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

    <?php } else { ?>
        <div class="alert alert-light text-center p-5 border shadow-sm">
            <img src="img/no-results.png" alt="" width="100" class="mb-3 opacity-50">
            <h4>Không tìm thấy món ăn nào!</h4>
            <p>Hãy thử tìm kiếm với từ khóa khác hoặc quay lại trang chủ.</p>
            <a href="index.php" class="btn btn-danger mt-2">Quay lại trang chủ</a>
        </div>
    <?php } ?>

</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script>
$(document).ready(function(){
    $(".like-btn").click(function(){
        var post_id = $(this).attr('post-id');
        var liked = $(this).attr('liked');
        var $this = $(this);

        if (liked == 1) {
            $this.attr('liked', '0').removeClass('text-danger fa-heart').addClass('fa-heart-o');
        } else {
            $this.attr('liked', '1').addClass('text-danger fa-heart').removeClass('fa-heart-o');
        }

        // Cập nhật số lượng like bằng load()
        $this.next().load("admin/like-unlike.php", {
            post_id: post_id
        });
    });
});
</script>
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