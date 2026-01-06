<?php  
session_start();

// 1. Sửa đường dẫn include: Nhảy ra ngoài thư mục admin để tìm db_conn.php
$db_path = __DIR__ . "/../db_conn.php";
if (file_exists($db_path)) {
    include $db_path;
} else {
    die("Lỗi: Không tìm thấy file db_conn.php tại " . $db_path);
}

// 2. Kiểm tra đăng nhập và dữ liệu đầu vào
if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    
    // Hỗ trợ lấy post_id từ cả Form Data ($_POST) và JSON (Fetch API)
    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
    if ($post_id <= 0) {
        $json = json_decode(file_get_contents('php://input'), true);
        $post_id = isset($json['post_id']) ? intval($json['post_id']) : 0;
    }

    if ($post_id <= 0) {
        echo "invalid_id";
        exit;
    }

    $user_id = $_SESSION['user_id'];

    try {
        // 3. Kiểm tra trạng thái Like hiện tại
        $sql = "SELECT * FROM post_like WHERE post_id = ? AND liked_by = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$post_id, $user_id]);

        if ($stmt->rowCount() > 0) {
            // Đã like -> Thực hiện Unlike
            $sql = "DELETE FROM post_like WHERE post_id = ? AND liked_by = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$post_id, $user_id]);
        } else {
            // Chưa like -> Thực hiện Like
            $sql = "INSERT INTO post_like (liked_by, post_id) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$user_id, $post_id]);
        }

        // 4. Lấy tổng số Like mới nhất để trả về giao diện
        $sql = "SELECT COUNT(*) FROM post_like WHERE post_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$post_id]);
        $current_likes = $stmt->fetchColumn();

        // 5. Lấy thông tin bài viết để đồng bộ lên Google Sheets (n8n)
        // Lưu ý: Tôi đã đổi 'crated_at' thành 'created_at' theo chuẩn database
        $sql = "SELECT post_title, created_at FROM post WHERE post_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$post_id]);
        $post = $stmt->fetch();

        if ($post) {
            // Dữ liệu gửi sang n8n
            $data = [
                'post_id'      => $post_id,
                'post_title'   => $post['post_title'],
                'likes'        => (int)$current_likes,
                'created_at'   => $post['created_at'],
                'last_updated' => date('Y-m-d H:i:s')
            ];

            // 6. GỌI WEBHOOK N8N
            $webhook_url = 'http://localhost:5678/webhook/blogfood-sync';
            $ch = curl_init($webhook_url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 2); // Timeout ngắn để không bắt user đợi lâu
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_exec($ch);
            curl_close($ch);
        }

        // Trả về số like cuối cùng cho Javascript cập nhật UI
        echo $current_likes;

    } catch (PDOException $e) {
        // Log lỗi nếu cần: error_log($e->getMessage());
        echo "db_error";
    }

} else {
    echo "not_logged_in";
}
?>