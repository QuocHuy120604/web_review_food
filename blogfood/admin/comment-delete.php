<?php 
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username']) && isset($_GET['comment_id'])) {

  $id = $_GET['comment_id'];

  include_once("../db_conn.php");
  include_once("model/CommentModel.php");

  $res = deleteCommentById($conn, $id);

  if ($res) {
      $sm = "Successfully deleted!"; 
      header("Location: comment-manage.php?success=$sm");
      exit;
  } else {
      $em = "Unknown error occurred"; 
      header("Location: comment-manage.php?error=$em");
      exit;
  }

} else {
    header("Location: ../admin-login.php");
    exit;
}