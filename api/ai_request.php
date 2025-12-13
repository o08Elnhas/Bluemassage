<?php
// api/ai_request.php
header('Content-Type: application/json');
require_once '../config/config.php';
require_once '../config/database.php';

$response = ['success' => false, 'message' => '', 'data' => null];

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

// Load settings from DB (fallback to config)
try {
    $db = new Database();
    $conn = $db->getConnection();
    $stmt = $conn->prepare("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('ai_enabled','ai_provider','claude_api_key')");
    $stmt->execute();
    $settingsArr = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $s = [];
    foreach ($settingsArr as $row) $s[$row['setting_key']] = $row['setting_value'];
} catch (Exception $e) {
    $s = [];
}

$ai_enabled = isset($s['ai_enabled']) ? (bool)$s['ai_enabled'] : (defined('AI_ENABLED') ? AI_ENABLED : false);
$ai_provider = $s['ai_provider'] ?? (defined('AI_PROVIDER') ? AI_PROVIDER : 'claude_haiku_4_5');
$claude_key = $s['claude_api_key'] ?? null;

if (!$ai_enabled) {
    $response['message'] = 'خدمة AI معطلة حالياً.';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

$prompt = $_POST['prompt'] ?? '';
if (empty($prompt)) {
    $response['message'] = 'نص الطلب فارغ.';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

// If provider is Claude and key is present, perform request (simple example using cURL)
if ($ai_provider === 'claude_haiku_4_5') {
    if (empty($claude_key)) {
        $response['message'] = 'مفتاح Claude غير مُوفر. الرجاء إدخاله في إعدادات النظام.';
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // مثال استدعاء مختصر — تأكد من تحديث نقطة النهاية وواجهة API بحسب توثيق المزود
    $apiUrl = 'https://api.anthropic.com/v1/claude/haiku-4.5'; // placeholder; تحقق من نقطة النهاية الحقيقية
    $payload = json_encode([
        'model' => 'claude- haiku-4.5',
        'prompt' => $prompt,
        'max_tokens' => 300
    ]);

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $claude_key
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    $result = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);

    if ($err) {
        $response['message'] = 'خطأ في الاتصال بمزود AI: ' . $err;
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }

    $response['success'] = true;
    $response['data'] = json_decode($result, true);
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

$response['message'] = 'مزود AI غير مدعوم.';
echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>