<?php
// api/get-offers.php
header('Content-Type: application/json');
require_once '../config/config.php';
require_once '../config/database.php';

$response = ['success' => false, 'message' => ''];

try {
    $db = new Database();
    $conn = $db->getConnection();

    $query = "SELECT id, title, description, duration, price, image_url FROM offers WHERE is_active = TRUE ORDER BY id ASC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $offers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $response['success'] = true;
    $response['offers'] = $offers;

} catch (Exception $e) {
    $response['message'] = 'خطأ في قاعدة البيانات: ' . $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>
