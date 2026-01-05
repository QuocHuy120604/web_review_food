<?php 
session_start();

// Kiểm tra quyền Admin
if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {
    include "../../db_conn.php";

    if (isset($_POST['title']) && isset($_POST['text']) && isset($_POST['category'])) {
        
        $title = $_POST['title'];
        $text = $_POST['text'];
        $category_id = $_POST['category']; // ID nhận từ thẻ <select>

        if (empty($title)) {
            header("Location: ../post-add.php?error=Title is required");
            exit;
        } else if (empty($text)) {
            header("Location: ../post-add.php?error=Content is required");
            exit;
        } else {
            // Xử lý File ảnh bìa
            $new_img_name = "default.png"; // Ảnh mặc định nếu không upload
            if (isset($_FILES['cover']['name']) && !empty($_FILES['cover']['name'])) {
                $img_name = $_FILES['cover']['name'];
                $tmp_name = $_FILES['cover']['tmp_name'];
                $error = $_FILES['cover']['error'];

                if ($error === 0) {
                    $img_ex = pathinfo($img_name, PATHINFO_EXTENSION);
                    $img_ex_lc = strtolower($img_ex);
                    $allowed_exs = array("jpg", "jpeg", "png");

                    if (in_array($img_ex_lc, $allowed_exs)) {
                        $new_img_name = uniqid("COVER-", true).'.'.$img_ex_lc;
                        $img_upload_path = '../../upload/blog/'.$new_img_name;
                        move_uploaded_file($tmp_name, $img_upload_path);
                    } else {
                        header("Location: ../post-add.php?error=You can't upload files of this type");
                        exit;
                    }
                }
            }

            // ===== ĐOẠN SỬA LỖI SQL TẠI ĐÂY =====
            // Thay 'category' bằng 'category_id' cho khớp với Database
            $sql = "INSERT INTO post (post_title, post_text, category_id, cover_url) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $res = $stmt->execute([$title, $text, $category_id, $new_img_name]);

            if ($res) {
                header("Location: ../post-add.php?success=New post created successfully");
                exit;
            } else {
                header("Location: ../post-add.php?error=Unknown error occurred");
                exit;
            }
        }
    } else {
        header("Location: ../post-add.php");
        exit;
    }
} else {
    header("Location: ../admin-login.php");
    exit;
}