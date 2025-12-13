<?php
// api/update-booking-status.php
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

    // قراءة البيانات المرسلة كـ JSON
    $data = json_decode(file_get_contents("php://input"), true);
    
    $booking_id = sanitize($data['id'] ?? '');
    $status = sanitize($data['status'] ?? '');

    // التحقق من صحة البيانات
    if (empty($booking_id) || empty($status)) {
        $response['message'] = 'معرف الحجز أو الحالة مفقود.';
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // التحقق من أن الحالة المدخلة صحيحة
    $valid_statuses = ['pending', 'confirmed', 'cancelled', 'completed'];
    if (!in_array($status, $valid_statuses)) {
        $response['message'] = 'حالة غير صالحة.';
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // تحديث الحالة في قاعدة البيانات
    $query = "UPDATE bookings SET status = :status, updated_at = NOW() WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':id', $booking_id);

    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'تم تحديث حالة الحجز بنجاح.';
    } else {
        $response['message'] = 'فشل في تحديث حالة الحجز.';
    }

} catch (Exception $e) {
    $response['message'] = 'خطأ في قاعدة البيانات: ' . $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>
