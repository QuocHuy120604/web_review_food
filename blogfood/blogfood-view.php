<?php 
session_start();
$logged = false;
$user_id = 0;
if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    $logged = true;
    $user_id = $_SESSION['user_id'];
}

if (!isset($_GET['post_id'])) {
    header("Location: index.php");
    exit;
}

include_once("db_conn.php");
include_once("admin/model/PostModel.php");
include_once("admin/model/CommentModel.php");
include_once("admin/model/CategoryModel.php"); 

$post_id = (int)$_GET['post_id'];
$post = getById($conn, $post_id);
if (!$post) {
    header("Location: index.php");
    exit;
}

$comments = getCommentsByPostID($conn, $post_id);

if (!is_array($comments)) {
    $comments = [];
}
$categories = get5Categories($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?=htmlspecialchars($post['post_title'])?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'inc/NavBar.php'; ?>

<div class="container mt-5">
    <section class="d-flex">
        <main class="main-blogfood">
            <div class="card main-blogfood-card mb-5">
                <img src="upload/blogfood/<?=$post['cover_url']?>" class="card-img-top" alt="<?=htmlspecialchars($post['post_title'])?>">
                <div class="card-body">
                    <h5 class="card-title"><?=htmlspecialchars($post['post_title'])?></h5>
                    <p class="card-text"><?=$post['post_text']?></p>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <div class="react-btns">
                            <?php 
                            $liked = ($logged) ? isLikedByUserID($conn, $post_id, $user_id) : false;
                            ?>
                            <i class="fa fa-thumbs-up like-btn <?= ($liked) ? 'liked text-danger' : '' ?>" 
                               post-id="<?=$post_id?>" liked="<?= ($liked) ? 1 : 0 ?>"></i>
                            Likes (<span class="like-count"><?=likeCountByPostID($conn, $post_id)?></span>)
                            <i class="fa fa-comment"></i> Comments (<?=CountByPostID($conn, $post_id)?>)
                        </div>
                        <small class="text-muted"><?=date("d/m/Y H:i", strtotime($post['created_at']))?></small>
                    </div>

                    <form action="php/comment.php" method="post" id="comments" class="mt-4">
                        <input type="text" name="post_id" value="<?=$post_id?>" hidden>
                        <input type="text" class="form-control mb-2" name="comment" placeholder="Viết bình luận...">
                        <button type="submit" class="btn btn-primary btn-sm">Comment</button>
                    </form>

                    <hr>
                    <div class="comments">
                        <?php foreach ($comments as $comment):
                            $user = getUserByID($conn, $comment['user_id']);
                        ?>
                        <div class="comment d-flex mb-3">
                            <img src="img/user_default.png" width="40" height="40" class="rounded-circle">
                            <div class="p-2 ms-2 bg-light rounded w-100">
                                <span class="fw-bold">@<?= ($user) ? htmlspecialchars($user['username']) : "Người dùng ẩn" ?></span>
                                <p class="mb-1"><?=htmlspecialchars($comment['comment'])?></p>
                                <small class="text-muted"><?=date("d/m/Y H:i", strtotime($comment['created_at']))?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </main>

        <aside class="aside-main ms-3">
            <div class="list-group category-aside">
                <a class="list-group-item active">Top chuyên mục</a>
                <?php foreach ($categories as $category) { ?>
                    <a href="category.php?category_id=<?=$category['id']?>" class="list-group-item list-group-item-action">
                        <?=htmlspecialchars($category['category'])?>
                    </a>
                <?php } ?>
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
        var $btn = $(this);
        var $count = $btn.siblings('span.like-count');

        if (liked == 1) {
            $btn.attr('liked','0').removeClass('liked text-danger');
        } else {
            $btn.attr('liked','1').addClass('liked text-danger');
        }

        $count.load("admin/like-unlike.php", { post_id: post_id });
    });
});
</script>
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
