<?php
session_start();
include("staffsession.php");
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = intval($_POST['id'] ?? 0);

    if ($action === 'delete') {
        if ($id > 0) {
            $sql = "DELETE FROM chatbot WHERE id = $id";
            if (mysqli_query($conn, $sql)) {
                echo json_encode(["status" => "success", "message" => "Đã xóa thành công"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Lỗi cơ sở dữ liệu: " . mysqli_error($conn)]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "ID không hợp lệ"]);
        }
        exit();
    }

    if ($action === 'update') {
        $queries = mysqli_real_escape_string($conn, $_POST['queries'] ?? '');
        $replies = mysqli_real_escape_string($conn, $_POST['replies'] ?? '');

        if ($id > 0 && !empty($queries) && !empty($replies)) {
            $sql = "UPDATE chatbot SET queries = '$queries', replies = '$replies' WHERE id = $id";
            if (mysqli_query($conn, $sql)) {
                echo json_encode(["status" => "success", "message" => "Đã cập nhật thành công"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Lỗi cơ sở dữ liệu: " . mysqli_error($conn)]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Dữ liệu không hợp lệ"]);
        }
        exit();
    }
}

echo json_encode(["status" => "error", "message" => "Yêu cầu không hợp lệ"]);
exit();
?>
