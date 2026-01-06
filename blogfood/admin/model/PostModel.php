<?php

function getAll($conn){
   $sql = "SELECT * FROM post WHERE publish=1 ORDER BY post_id DESC";
   $stmt = $conn->prepare($sql);
   $stmt->execute();
   return ($stmt->rowCount() >= 1) ? $stmt->fetchAll() : 0;
}

function getAllDeep($conn){
   $sql = "SELECT * FROM post";
   $stmt = $conn->prepare($sql);
   $stmt->execute();
   return ($stmt->rowCount() >= 1) ? $stmt->fetchAll() : 0;
}

function getById($conn, $id){
   $sql = "SELECT * FROM post WHERE post_id=? AND publish=1";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$id]);
   return ($stmt->rowCount() >= 1) ? $stmt->fetch() : 0;
}

function getByIdDeep($conn, $id){
   $sql = "SELECT * FROM post WHERE post_id=?";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$id]);
   return ($stmt->rowCount() >= 1) ? $stmt->fetch() : 0;
}

function serach($conn, $key){
   $key = "%{$key}%";
   $sql = "SELECT * FROM post 
           WHERE publish=1 AND (post_title LIKE ? OR post_text LIKE ?)";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$key, $key]);
   return ($stmt->rowCount() >= 1) ? $stmt->fetchAll() : 0;
}

function deleteById($conn, $id){
   $sql = "DELETE FROM post WHERE post_id=?";
   $stmt = $conn->prepare($sql);
   return $stmt->execute([$id]) ? 1 : 0;
}

function getUserByID($conn, $id){
   $sql = "SELECT id, firstname, username FROM users WHERE id=?";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$id]);
   return ($stmt->rowCount() >= 1) ? $stmt->fetch() : 0;
}

function getAllPostsByCategory($conn, $category_id){
   $sql = "SELECT * FROM post WHERE category_id=? AND publish=1 ORDER BY post_id DESC";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$category_id]);
   return ($stmt->rowCount() >= 1) ? $stmt->fetchAll() : 0;
}