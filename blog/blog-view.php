<?php 
session_start();
$logged = false;
if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
     $logged = true;
     $user_id = $_SESSION['user_id'];
}

if (isset($_GET['post_id'])) {
    include_once("db_conn.php");
    // Nạp các Model từ thư mục admin/model/
    include_once("admin/model/PostModel.php");
    include_once("admin/model/CommentModel.php");
    include_once("admin/model/CategoryModel.php"); 
    
    $id = $_GET['post_id'];
    
    $post = getById($conn, $id);
    $comments = getCommentsByPostID($conn, $id);
    // Sửa lại tên hàm cho đúng với CategoryModel.php (đã sửa typo)
    $categories = get5Categories($conn); 

    if ($post == 0) {
        header("Location: blog.php");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - <?=htmlspecialchars($post['post_title'])?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'inc/NavBar.php'; ?>
    
    <div class="container mt-5">
        <section class="d-flex">
            <main class="main-blog">
                <div class="card main-blog-card mb-5">
                    <img src="upload/blog/<?=$post['cover_url']?>" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title"><?=$post['post_title']?></h5>
                        <p class="card-text"><?=$post['post_text']?></p>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <div class="react-btns">
                                <?php 
                                $post_id = $post['post_id'];
                                if ($logged) {
                                    $liked = isLikedByUserID($conn, $post_id, $user_id);
                                    if($liked){
                                ?>
                                    <i class="fa fa-thumbs-up liked like-btn" 
                                       post-id="<?=$post_id?>"
                                       liked="1" aria-hidden="true"></i>
                                <?php }else{ ?>
                                    <i class="fa fa-thumbs-up like like-btn"
                                       post-id="<?=$post_id?>"
                                       liked="0" aria-hidden="true"></i>
                                <?php } } else { ?>
                                    <i class="fa fa-thumbs-up" aria-hidden="true"></i>
                                <?php } ?>
                                
                                Likes ( <span class="like-count"><?php echo likeCountByPostID($conn, $post['post_id']); ?></span> )
                                
                                <i class="fa fa-comment" aria-hidden="true"></i> comments (
                                    <?php echo CountByPostID($conn, $post['post_id']); ?>
                                )
                            </div>  
                            <small class="text-body-secondary"><?=$post['created_at']?></small>
                        </div>

                        <form action="php/comment.php" method="post" id="comments" class="mt-4">
                            <h5 class="text-secondary">Add comment</h5>
                            <?php if(isset($_GET['error'])){ ?>
                                <div class="alert alert-danger"><?=htmlspecialchars($_GET['error'])?></div>
                            <?php } ?>
                            <?php if(isset($_GET['success'])){ ?>
                                <div class="alert alert-success"><?=htmlspecialchars($_GET['success'])?></div>
                            <?php } ?>
                            
                            <div class="mb-3">
                                <input type="text" class="form-control" name="comment" placeholder="Write a comment...">
                                <input type="text" name="post_id" value="<?=$id?>" hidden>
                            </div>
                            <button type="submit" class="btn btn-primary">Comment</button>
                        </form> 
                        <hr>
                        
                        <div class="comments">
                            <?php if($comments != 0){ 
                                foreach ($comments as $comment) {
                                    $u = getUserByID($conn, $comment['user_id']);
                            ?>
                            <div class="comment d-flex mb-3">
                                <div>
                                    <img src="img/user_default.png" width="40" height="40" class="rounded-circle">
                                </div>
                                <div class="p-2 ms-2 bg-light rounded w-100">
                                    <span class="fw-bold">@<?= ($u != 0) ? htmlspecialchars($u['username']) : "Người dùng ẩn"; ?></span>
                                    <p class="mb-1"><?=htmlspecialchars($comment['comment'])?></p>
                                    <small class="text-muted"><?=$comment['created_at']?></small>
                                </div>
                            </div>
                            <?php }} ?>
                        </div>
                    </div>
                </div>
            </main>

            <aside class="aside-main ms-3">
                <div class="list-group category-aside">
                    <a href="#" class="list-group-item list-group-item-action active">Category</a>
                    <?php if($categories != 0) { 
                        foreach ($categories as $category ) { ?>
                        <a href="category.php?category_id=<?=$category['id']?>" class="list-group-item list-group-item-action">
                            <?=htmlspecialchars($category['category'])?>
                        </a>
                    <?php } } ?>
                </div>
            </aside>
        </section>
    </div>

    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
            $(".like-btn").click(function(){
                var post_id = $(this).attr('post-id');
                var liked = $(this).attr('liked');
                var $btn = $(this);
                var $count = $btn.siblings('span.like-count');

                if (liked == 1) {
                    $btn.attr('liked', '0');
                    $btn.removeClass('liked');
                } else {
                    $btn.attr('liked', '1');
                    $btn.addClass('liked');
                }
                
                // Gửi request đến admin/like-unlike.php
                $count.load("admin/like-unlike.php", {
                    post_id: post_id
                });
            });
        });
    </script>
</body>
</html>
<?php 
} else {
    header("Location: blog.php");
    exit;
} 
?>