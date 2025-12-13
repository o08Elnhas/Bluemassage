<?php
// api/delete-offer.php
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

    $offer_id = sanitize($_GET['id'] ?? '');

    if (empty($offer_id)) {
        $response['message'] = 'معرف العرض مفقود.';
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }

    $query = "DELETE FROM offers WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id', $offer_id);

    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'تم حذف العرض بنجاح.';
    } else {
        $response['message'] = 'فشل في حذف العرض.';
    }

} catch (Exception $e) {
    $response['message'] = 'خطأ في قاعدة البيانات: ' . $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>
