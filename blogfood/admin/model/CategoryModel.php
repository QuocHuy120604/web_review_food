<?php

function getAllCategories($conn){
   $sql = "SELECT * FROM category ORDER BY category";
   $stmt = $conn->prepare($sql);
   $stmt->execute();
   return ($stmt->rowCount() >= 1) ? $stmt->fetchAll() : 0;
}

function getCategoryById($conn, $id){
   $sql = "SELECT * FROM category WHERE id=?";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$id]);
   return ($stmt->rowCount() >= 1) ? $stmt->fetch() : 0;
}

function get5Categories($conn){
   $sql = "SELECT * FROM category LIMIT 5";
   $stmt = $conn->prepare($sql);
   $stmt->execute();
   return ($stmt->rowCount() >= 1) ? $stmt->fetchAll() : 0;
}

function deleteCategoryById($conn, $id){
   $sql = "DELETE FROM category WHERE id=?";
   $stmt = $conn->prepare($sql);
   $res = $stmt->execute([$id]);
   return $res;
}