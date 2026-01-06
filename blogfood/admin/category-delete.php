<?php 
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username']) && isset($_GET['id'])) {

  $id = $_GET['id'];

  include_once("../db_conn.php");
  include_once("model/CategoryModel.php");

  // Lưu ý: Đảm bảo hàm deleteCategoryById đã có trong CategoryModel.php
  $res = deleteCategoryById($conn, $id);

  if ($res) {
      $sm = "Successfully deleted!"; 
      header("Location: category-manage.php?success=$sm");
      exit;
  } else {
      $em = "Unknown error occurred"; 
      header("Location: category-manage.php?error=$em");
      exit;
  }

} else {
    header("Location: ../admin-login.php");
    exit;
}