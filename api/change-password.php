<?php
// api/change-password.php
header('Content-Type: application/json');
require_once '../config/config.php';
require_once '../config/database.php';

$response = ['success' => false, 'message' => ''];

// التحقق من تسجيل الدخول
if (!isLoggedIn()) {
    $response['message'] = 'غير مصرح لك بالوصول.';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'طريقة الطلب غير مدعومة.';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $db = new Database();
    $conn = $db->getConnection();

    $admin_id = $_SESSION['admin_id'];
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // التحقق من صحة البيانات
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $response['message'] = 'جميع الحقول مطلوبة.';
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($new_password !== $confirm_password) {
        $response['message'] = 'كلمة المرور الجديدة وتأكيدها غير متطابقين.';
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // جلب كلمة المرور المشفرة الحالية
    $query = "SELECT password_hash FROM admins WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id', $admin_id);
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$admin || !password_verify($current_password, $admin['password_hash'])) {
        $response['message'] = 'كلمة المرور الحالية غير صحيحة.';
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // تشفير كلمة المرور الجديدة وتحديثها
    $new_password_hash = password_hash($new_password, PASSWORD_BCRYPT);
    $updateQuery = "UPDATE admins SET password_hash = :new_hash WHERE id = :id";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bindParam(':new_hash', $new_password_hash);
    $updateStmt->bindParam(':id', $admin_id);

    if ($updateStmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'تم تغيير كلمة المرور بنجاح.';
    } else {
        $response['message'] = 'فشل في تغيير كلمة المرور.';
    }

} catch (Exception $e) {
    $response['message'] = 'خطأ في قاعدة البيانات: ' . $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>
