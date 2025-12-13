<?php
// admin/dashboard.php
require_once '../config/config.php';
require_once '../config/database.php';

// التحقق من تسجيل الدخول
if (!isLoggedIn()) {
    redirect('login.php');
}

// الحصول على البيانات الإحصائية
$db = new Database();
$conn = $db->getConnection();

// عدد الحجوزات المعلقة
$pendingQuery = "SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'";
$pendingStmt = $conn->prepare($pendingQuery);
$pendingStmt->execute();
$pendingCount = $pendingStmt->fetch(PDO::FETCH_ASSOC)['count'];

// عدد الحجوزات اليوم
$todayQuery = "SELECT COUNT(*) as count FROM bookings WHERE DATE(booking_date) = CURDATE()";
$todayStmt = $conn->prepare($todayQuery);
$todayStmt->execute();
$todayCount = $todayStmt->fetch(PDO::FETCH_ASSOC)['count'];

// إجمالي الحجوزات
$totalQuery = "SELECT COUNT(*) as count FROM bookings";
$totalStmt = $conn->prepare($totalQuery);
$totalStmt->execute();
$totalCount = $totalStmt->fetch(PDO::FETCH_ASSOC)['count'];

// عدد الخدمات
$offersQuery = "SELECT COUNT(*) as count FROM offers WHERE is_active = 1";
$offersStmt = $conn->prepare($offersQuery);
$offersStmt->execute();
$offersCount = $offersStmt->fetch(PDO::FETCH_ASSOC)['count'];

// آخر 5 حجوزات
$recentQuery = "SELECT b.*, o.title as offer_title FROM bookings b 
                LEFT JOIN offers o ON b.offer_id = o.id 
                ORDER BY b.created_at DESC LIMIT 5";
$recentStmt = $conn->prepare($recentQuery);
$recentStmt->execute();
$recentBookings = $recentStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - مركز سبأ للمساج</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-container">
    <!-- الشريط الجانبي -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-spa"></i> <span>سبأ</span></h2>
            <p>لوحة التحكم</p>
        </div>
        
        <nav class="sidebar-nav">
            <ul>
                <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> <span>الرئيسية</span></a></li>
                <li><a href="bookings.php"><i class="fas fa-calendar"></i> <span>الحجوزات</span></a></li>
                <li><a href="offers.php"><i class="fas fa-gift"></i> <span>العروض</span></a></li>
                <li><a href="facebook-ads.php"><i class="fab fa-facebook"></i> <span>فيسبوك</span></a></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> <span>الإعدادات</span></a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>تسجيل الخروج</span></a></li>
            </ul>
        </nav>
    </aside>

    <!-- المحتوى الرئيسي -->
    <main class="admin-main">
        <!-- رأس الصفحة -->
        <div class="admin-header">
            <h1><i class="fas fa-chart-line"></i> لوحة التحكم</h1>
            <div class="admin-user">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['admin_name'] ?? 'مدير'; ?></span>
            </div>
        </div>

        <!-- زر اختبار AI -->
        <div style="margin-bottom: 20px;">
            <button id="testAiBtn" class="btn btn-success" style="background: #4CAF50;">
                <i class="fas fa-robot"></i> اختبار اتصال Claude AI
            </button>
        </div>

        <!-- بطاقات الإحصائيات -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-icon" style="background: #FF9800;">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div class="stat-info">
                    <h3 id="pendingCount"><?php echo $pendingCount; ?></h3>
                    <p>حجوزات معلقة</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background: #4CAF50;">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-info">
                    <h3 id="todayCount"><?php echo $todayCount; ?></h3>
                    <p>حجوزات اليوم</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background: #2196F3;">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-info">
                    <h3 id="totalCount"><?php echo $totalCount; ?></h3>
                    <p>إجمالي الحجوزات</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background: #9C27B0;">
                    <i class="fas fa-gift"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $offersCount; ?></h3>
                    <p>الخدمات النشطة</p>
                </div>
            </div>
        </div>

        <!-- آخر الحجوزات -->
        <div class="admin-section">
            <h2><i class="fas fa-list"></i> آخر الحجوزات</h2>
            
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>الخدمة</th>
                            <th>التاريخ والوقت</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recentBookings)): ?>
                            <?php foreach ($recentBookings as $booking): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['offer_title'] ?? 'غير محدد'); ?></td>
                                    <td><?php echo date('Y-m-d H:i', strtotime($booking['booking_date'] . ' ' . $booking['booking_time'])); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $booking['status']; ?>">
                                            <?php 
                                            $statusLabels = [
                                                'pending' => 'قيد الانتظار',
                                                'confirmed' => 'مؤكد',
                                                'cancelled' => 'ملغي',
                                                'completed' => 'مكتمل'
                                            ];
                                            echo $statusLabels[$booking['status']] ?? 'غير معروف';
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="manage-bookings.php?id=<?php echo $booking['id']; ?>" class="btn-action btn-view">
                                            <i class="fas fa-eye"></i> عرض
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 20px;">
                                    <i class="fas fa-inbox"></i> لا توجد حجوزات حتى الآن
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 20px; text-align: center;">
                <a href="bookings.php" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> عرض جميع الحجوزات
                </a>
            </div>
        </div>
    </main>

    <!-- Modal اختبار AI -->
    <div id="aiTestModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 1000; flex-display: flex; align-items: center; justify-content: center;">
        <div style="background: white; border-radius: 8px; padding: 30px; max-width: 500px; width: 90%; box-shadow: 0 4px 20px rgba(0,0,0,0.3); direction: rtl; text-align: right;">
            <h2 style="margin-top: 0; color: #333;">
                <i class="fas fa-robot"></i> اختبار Claude AI
            </h2>
            
            <div id="aiStatus" style="margin-bottom: 20px; padding: 10px; border-radius: 4px; display: none;">
                <span id="aiStatusText"></span>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">نص الاختبار:</label>
                <textarea id="aiPrompt" placeholder="أدخل نص الطلب هنا..." style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-family: Cairo, sans-serif; resize: vertical; min-height: 100px;"></textarea>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">النتيجة:</label>
                <div id="aiResult" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; background: #f9f9f9; min-height: 80px; max-height: 200px; overflow-y: auto; word-wrap: break-word;">
                    <span style="color: #999;">سيظهر الرد هنا...</span>
                </div>
            </div>
            
            <div style="display: flex; gap: 10px; justify-content: flex-start;">
                <button id="aiSendBtn" onclick="sendAiTest()" style="flex: 1; padding: 10px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
                    <i class="fas fa-paper-plane"></i> إرسال
                </button>
                <button onclick="closeAiModal()" style="flex: 1; padding: 10px; background: #999; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
                    إغلاق
                </button>
            </div>
        </div>
    </div>

    <script src="../assets/js/admin.js"></script>
    <script>
        // فتح modal اختبار AI
        document.getElementById('testAiBtn')?.addEventListener('click', function() {
            document.getElementById('aiTestModal').style.display = 'flex';
            document.getElementById('aiPrompt').focus();
        });

        // إغلاق modal
        function closeAiModal() {
            document.getElementById('aiTestModal').style.display = 'none';
            document.getElementById('aiPrompt').value = '';
            document.getElementById('aiResult').innerHTML = '<span style="color: #999;">سيظهر الرد هنا...</span>';
            document.getElementById('aiStatus').style.display = 'none';
        }

        // إرسال طلب اختبار AI
        async function sendAiTest() {
            const prompt = document.getElementById('aiPrompt').value.trim();
            const statusDiv = document.getElementById('aiStatus');
            const resultDiv = document.getElementById('aiResult');
            const sendBtn = document.getElementById('aiSendBtn');

            if (!prompt) {
                showStatus('خطأ: يرجى إدخال نص الطلب', 'error');
                return;
            }

            sendBtn.disabled = true;
            showStatus('جاري الإرسال...', 'info');
            resultDiv.innerHTML = '<span style="color: #999;">انتظر قليلاً...</span>';

            try {
                const formData = new FormData();
                formData.append('prompt', prompt);

                const response = await fetch('../api/ai_request.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showStatus('تم الاتصال بنجاح! ✓', 'success');
                    resultDiv.innerHTML = '<pre style="margin: 0; white-space: pre-wrap; word-wrap: break-word; color: #333;">' + 
                        JSON.stringify(data.data, null, 2) + '</pre>';
                } else {
                    showStatus('خطأ: ' + (data.message || 'فشل الاتصال'), 'error');
                    resultDiv.innerHTML = '<span style="color: #d32f2f;">' + (data.message || 'لا توجد تفاصيل إضافية') + '</span>';
                }
            } catch (error) {
                showStatus('خطأ شبكة: ' + error.message, 'error');
                resultDiv.innerHTML = '<span style="color: #d32f2f;">خطأ في الاتصال بالخادم</span>';
            } finally {
                sendBtn.disabled = false;
            }
        }

        // عرض رسالة الحالة
        function showStatus(message, type) {
            const statusDiv = document.getElementById('aiStatus');
            const statusText = document.getElementById('aiStatusText');
            
            statusDiv.style.display = 'block';
            statusText.textContent = message;
            
            if (type === 'success') {
                statusDiv.style.background = '#d4edda';
                statusDiv.style.color = '#155724';
                statusDiv.style.border = '1px solid #c3e6cb';
            } else if (type === 'error') {
                statusDiv.style.background = '#f8d7da';
                statusDiv.style.color = '#721c24';
                statusDiv.style.border = '1px solid #f5c6cb';
            } else {
                statusDiv.style.background = '#e7f3ff';
                statusDiv.style.color = '#0c5aa0';
                statusDiv.style.border = '1px solid #b3d9ff';
            }
        }

        // إغلاق modal عند الضغط خارجه
        document.getElementById('aiTestModal').addEventListener('click', function(e) {
            if (e.target === this) closeAiModal();
        });
    </script>
</body>
</html>
