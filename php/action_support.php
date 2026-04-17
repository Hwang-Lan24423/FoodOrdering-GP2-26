<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';

$action = $_POST['action'] ?? '';

if ($action === 'chat') {
    $text = mysqli_real_escape_string($conn, $_POST['text'] ?? '');
    
    // Logic tương tự message.php
    $sql = "SELECT replies FROM chatbot WHERE queries LIKE '%$text%'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo $row['replies'];
    } else {
        echo "Xin lỗi, tôi chưa hiểu ý bạn. Tuy nhiên, bạn có thể nhấn vào nút 'Gặp nhân viên hỗ trợ' bên dưới để gửi yêu cầu hỗ trợ trực tiếp nhé!";
    }
    exit();
}

if ($action === 'send_ticket') {
    if (!isset($_SESSION['id'])) {
        echo json_encode(['success' => false, 'error' => 'Bạn cần đăng nhập để thực hiện chức năng này.']);
        exit();
    }

    $userid = $_SESSION['id'];
    $fullname = mysqli_real_escape_string($conn, $_SESSION['username'] ?? 'Customer');
    $email = mysqli_real_escape_string($conn, $_SESSION['email'] ?? 'unknown@email.com');
    $subject = mysqli_real_escape_string($conn, $_POST['subject'] ?? 'No Subject');
    $message = mysqli_real_escape_string($conn, $_POST['message'] ?? '');

    $sql = "INSERT INTO tickets (userid, fullname, email, subject, message, status) 
            VALUES ($userid, '$fullname', '$email', '$subject', '$message', 'Open')";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
    exit();
}

echo "Invalid command";
?>
