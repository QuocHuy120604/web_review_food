<?php 
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username']) && isset($_GET['post_id'])) {

  $post_id = $_GET['post_id'];

  include_once("../db_conn.php");
  include_once("model/PostModel.php"); 
  include_once("model/CommentModel.php");

  $res = deleteById($conn, $post_id);
  $res2 = deleteCommentByPostId($conn, $post_id);
  $res3 = deleteLikeByPostId($conn, $post_id);

  if ($res) {
      $sm = "Successfully deleted!"; 
      header("Location: Post.php?success=$sm");
      exit;
  } else {
      $em = "Unknown error occurred"; 
      header("Location: Post.php?error=$em");
      exit;
  }

} else {
    header("Location: ../admin-login.php");
    exit;
}