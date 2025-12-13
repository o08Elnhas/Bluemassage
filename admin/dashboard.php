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
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap RTL CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    
    <!-- Font Awesome 6.4 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Cairo Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom Admin CSS -->
    <link rel="stylesheet" href="../assets/css/admin.css">
    
    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar sticky-top mb-4">
        <div class="container-fluid">
            <button class="btn btn-sm btn-outline-primary" id="sidebarToggle" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar">
                <i class="fas fa-bars"></i>
            </button>
            <span class="navbar-brand mb-0">
                <i class="fas fa-spa"></i>
                <span>مركز سبأ للمساج</span>
            </span>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['admin_name'] ?? 'مدير'; ?></span>
            </div>
        </div>
    </nav>

    <!-- Sidebar Offcanvas -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="adminSidebarLabel">
                <i class="fas fa-spa"></i> لوحة التحكم
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            <nav class="nav flex-column">
                <a href="dashboard.php" class="nav-link active">
                    <i class="fas fa-home"></i> <span>الرئيسية</span>
                </a>
                <a href="bookings.php" class="nav-link">
                    <i class="fas fa-calendar"></i> <span>الحجوزات</span>
                </a>
                <a href="offers.php" class="nav-link">
                    <i class="fas fa-gift"></i> <span>العروض</span>
                </a>
                <a href="facebook-ads.php" class="nav-link">
                    <i class="fab fa-facebook"></i> <span>فيسبوك</span>
                </a>
                <a href="settings.php" class="nav-link">
                    <i class="fas fa-cog"></i> <span>الإعدادات</span>
                </a>
                <hr>
                <a href="logout.php" class="nav-link text-danger">
                    <i class="fas fa-sign-out-alt"></i> <span>تسجيل الخروج</span>
                </a>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="page-header mb-5">
                <h1><i class="fas fa-chart-line"></i> لوحة التحكم</h1>
            </div>

            <!-- Test AI Button -->
            <div class="mb-4">
                <button id="testAiBtn" class="btn btn-success">
                    <i class="fas fa-robot"></i> اختبار اتصال Claude AI
                </button>
            </div>

            <!-- Statistics Cards -->
            <div class="row g-4 mb-5">
                <div class="col-md-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #FF9800;">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="pendingCount"><?php echo $pendingCount; ?></h3>
                            <p>حجوزات معلقة</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #4CAF50;">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="todayCount"><?php echo $todayCount; ?></h3>
                            <p>حجوزات اليوم</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #2196F3;">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="totalCount"><?php echo $totalCount; ?></h3>
                            <p>إجمالي الحجوزات</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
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
            </div>

            <!-- Recent Bookings -->
            <div class="admin-section">
                <h2><i class="fas fa-list"></i> آخر الحجوزات</h2>
                
                <div class="table-responsive">
                    <table class="table table-hover">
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
                                            <span class="badge bg-<?php 
                                                $statusClass = [
                                                    'pending' => 'warning',
                                                    'confirmed' => 'success',
                                                    'cancelled' => 'danger',
                                                    'completed' => 'info'
                                                ];
                                                echo $statusClass[$booking['status']] ?? 'secondary';
                                            ?>">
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
                                            <a href="manage-bookings.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> عرض
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-inbox"></i> لا توجد حجوزات حتى الآن
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="text-center mt-4">
                    <a href="bookings.php" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> عرض جميع الحجوزات
                    </a>
                </div>
            </div>
        </div>
    </main>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" dir="rtl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">تأكيد الحذف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-end">
                    <p>سيتم حذف <strong id="deleteItemName"></strong> ولا يمكن التراجع عن هذا الإجراء</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">حذف</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toastContainer" class="position-fixed bottom-0 start-0 p-3" style="z-index: 11;"></div>

    <!-- AI Test Modal -->
    <div class="modal fade" id="aiTestModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" dir="rtl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-robot"></i> اختبار Claude AI</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="aiStatus" class="alert" style="display: none;"></div>
                    
                    <div class="mb-3">
                        <label for="aiPrompt" class="form-label">نص الطلب</label>
                        <textarea id="aiPrompt" class="form-control" placeholder="أدخل نص الطلب هنا..." rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="aiResult" class="form-label">النتيجة</label>
                        <div id="aiResult" class="border rounded p-3 bg-light" style="min-height: 100px; max-height: 300px; overflow-y: auto;">
                            <small class="text-muted">سيظهر الرد هنا...</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                    <button type="button" id="aiSendBtn" class="btn btn-success" onclick="sendAiTest()">
                        <i class="fas fa-paper-plane"></i> إرسال
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Custom Admin JS -->
    <script src="../assets/js/admin.js"></script>
    
    <!-- AI Test Functionality -->
    <script>
        document.getElementById('testAiBtn')?.addEventListener('click', function() {
            const aiModal = new bootstrap.Modal(document.getElementById('aiTestModal'));
            aiModal.show();
            document.getElementById('aiPrompt').focus();
        });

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
            resultDiv.innerHTML = '<small class="text-muted">انتظر قليلاً...</small>';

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
                    resultDiv.innerHTML = '<pre style="margin: 0; white-space: pre-wrap; word-wrap: break-word; color: #333; font-family: monospace; font-size: 0.875rem;">' + 
                        JSON.stringify(data.data, null, 2) + '</pre>';
                } else {
                    showStatus('خطأ: ' + (data.message || 'فشل الاتصال'), 'error');
                    resultDiv.innerHTML = '<span class="text-danger">' + (data.message || 'لا توجد تفاصيل إضافية') + '</span>';
                }
            } catch (error) {
                showStatus('خطأ شبكة: ' + error.message, 'error');
                resultDiv.innerHTML = '<span class="text-danger">خطأ في الاتصال بالخادم</span>';
            } finally {
                sendBtn.disabled = false;
            }
        }

        function showStatus(message, type) {
            const statusDiv = document.getElementById('aiStatus');
            statusDiv.textContent = message;
            statusDiv.style.display = 'block';
            
            statusDiv.className = 'alert';
            if (type === 'success') {
                statusDiv.classList.add('alert-success');
            } else if (type === 'error') {
                statusDiv.classList.add('alert-danger');
            } else {
                statusDiv.classList.add('alert-info');
            }
        }
    </script>
</body>
</html>
