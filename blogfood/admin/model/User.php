<?php 

function getAllUsers($conn){
   $sql = "SELECT * FROM users ORDER BY id DESC";
   $stmt = $conn->prepare($sql);
   $stmt->execute();

   if($stmt->rowCount() >= 1){
   	   $users = $stmt->fetchAll();
   	   return $users;
   }else {
   	   return 0;
   }
}

function getUserByID($conn, $id){
   $sql = "SELECT * FROM users WHERE id=?";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$id]);

   if($stmt->rowCount() >= 1){
         $user = $stmt->fetch();
         return $user;
   }else {
         return 0;
   }
}