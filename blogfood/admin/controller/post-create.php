<?php 
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {
    include "../../db_conn.php"; // Đường dẫn đúng từ controller/ ra db_conn.php

    if (isset($_POST['title']) && isset($_POST['text']) && isset($_POST['category'])) {
        
        $title       = trim($_POST['title']);
        $text        = $_POST['text'];
        $category_id = $_POST['category'];

        // Validate
        if (empty($title)) {
            header("Location: ../post-add.php?error=Tiêu đề bài viết là bắt buộc");
            exit;
        }
        if (empty($text)) {
            header("Location: ../post-add.php?error=Nội dung bài viết là bắt buộc");
            exit;
        }

        // Xử lý ảnh bìa
        $new_img_name = "default.png";
        if (isset($_FILES['cover']) && $_FILES['cover']['error'] === 0) {
            $img_name = $_FILES['cover']['name'];
            $tmp_name = $_FILES['cover']['tmp_name'];
            $img_ex   = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
            $allowed  = ["jpg", "jpeg", "png"];

            if (in_array($img_ex, $allowed)) {
                $new_img_name = uniqid("COVER-", true) . '.' . $img_ex;
                $upload_path = '../../upload/blogfood/' . $new_img_name;
                move_uploaded_file($tmp_name, $upload_path);
            }
        }

        // Thêm bài viết vào database
        $sql = "INSERT INTO post (post_title, post_text, category_id, cover_url, created_at) 
                VALUES (?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $res = $stmt->execute([$title, $text, $category_id, $new_img_name]);

        if ($res) {
            $post_id = $conn->lastInsertId(); // Lấy ID bài vừa tạo

            // Chuẩn bị dữ liệu gửi sang n8n
            $data = [
                'post_id'        => $post_id,
                'post_title'     => $title,
                'likes'          => 0,
                'created_at'   => date('Y-m-d', strtotime($post['created_at'] ?? 'now')), // hoặc lấy từ DB nếu cần
                'last_updated'   => date('Y-m-d H:i:s')
            ];

            // === GỌI WEBHOOK N8N ĐỂ SYNC VÀO GOOGLE SHEETS ===
            $webhook_url = 'http://localhost:5678/webhook/blogfood-sync'; // ⚠️ THAY BẰNG URL THỰC TẾ CỦA BẠN

            $ch = curl_init($webhook_url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Nếu dùng HTTPS tự ký
            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            // (Tùy chọn) Ghi log để debug
            // error_log("n8n sync - post_id: $post_id | HTTP: $http_code | Response: $response");

            header("Location: ../post-add.php?success=Bài viết mới đã được tạo thành công!");
            exit;
        } else {
            header("Location: ../post-add.php?error=Có lỗi xảy ra khi tạo bài viết");
            exit;
        }
    } else {
        header("Location: ../post-add.php");
        exit;
    }
} else {
    header("Location: ../../admin-login.php");
    exit;
}
?>