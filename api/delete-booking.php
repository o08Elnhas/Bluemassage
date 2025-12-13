<?php
// api/delete-booking.php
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

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE' && !isset($_GET['id'])) {
    $response['message'] = 'طريقة الطلب غير مدعومة أو المعرف مفقود.';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $db = new Database();
    $conn = $db->getConnection();

    $booking_id = sanitize($_GET['id'] ?? '');

    if (empty($booking_id)) {
        $response['message'] = 'معرف الحجز مفقود.';
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }

    $query = "DELETE FROM bookings WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id', $booking_id);

    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'تم حذف الحجز بنجاح.';
    } else {
        $response['message'] = 'فشل في حذف الحجز.';
    }

} catch (Exception $e) {
    $response['message'] = 'خطأ في قاعدة البيانات: ' . $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>
