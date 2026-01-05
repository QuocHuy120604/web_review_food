<?php

function getAllComment($conn){
   $sql = "SELECT * FROM comment";
   $stmt = $conn->prepare($sql);
   $stmt->execute();
   return ($stmt->rowCount() >= 1) ? $stmt->fetchAll() : 0;
}

function CountByPostID($conn, $id){
   $sql = "SELECT * FROM comment WHERE post_id=?";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$id]);
   return $stmt->rowCount();
}

function likeCountByPostID($conn, $id){
   $sql = "SELECT * FROM post_like WHERE post_id=?";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$id]);
   return $stmt->rowCount();
}

function isLikedByUserID($conn, $post_id, $user_id){
   $sql = "SELECT * FROM post_like WHERE post_id=? AND liked_by=?";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$post_id, $user_id]);
   return ($stmt->rowCount() > 0) ? 1 : 0;
}

function getCommentsByPostID($conn, $id){
   $sql = "SELECT * FROM comment WHERE post_id=? ORDER BY comment_id DESC";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$id]);
   return ($stmt->rowCount() >= 1) ? $stmt->fetchAll() : 0;
}

function deleteCommentByPostId($conn, $post_id){
   $sql = "DELETE FROM comment WHERE post_id=?";
   $stmt = $conn->prepare($sql);
   return $stmt->execute([$post_id]);
}

function deleteLikeByPostId($conn, $post_id){
   $sql = "DELETE FROM post_like WHERE post_id=?";
   $stmt = $conn->prepare($sql);
   return $stmt->execute([$post_id]);
}

function deleteCommentById($conn, $id){
   $sql = "DELETE FROM comment WHERE comment_id=?";
   $stmt = $conn->prepare($sql);
   $res = $stmt->execute([$id]);
   return $res;
}