<?php
// admin/facebook-ads.php
require_once '../config/config.php';
require_once '../config/database.php';

// التحقق من تسجيل الدخول
if (!isLoggedIn()) {
    redirect('login.php');
}

$db = new Database();
$conn = $db->getConnection();

// الحصول على إحصائيات الحجوزات حسب المصدر
$sourceQuery = "SELECT source, COUNT(*) as count FROM bookings GROUP BY source";
$sourceStmt = $conn->prepare($sourceQuery);
$sourceStmt->execute();
$sourceStats = $sourceStmt->fetchAll(PDO::FETCH_ASSOC);

// الحصول على الحجوزات من فيسبوك
$facebookQuery = "SELECT * FROM bookings WHERE source = 'facebook' ORDER BY created_at DESC LIMIT 20";
$facebookStmt = $conn->prepare($facebookQuery);
$facebookStmt->execute();
$facebookBookings = $facebookStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة إعلانات فيسبوك - مركز سبأ للمساج</title>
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
                <li><a href="dashboard.php"><i class="fas fa-home"></i> <span>الرئيسية</span></a></li>
                <li><a href="bookings.php"><i class="fas fa-calendar"></i> <span>الحجوزات</span></a></li>
                <li><a href="offers.php"><i class="fas fa-gift"></i> <span>العروض</span></a></li>
                <li><a href="facebook-ads.php" class="active"><i class="fab fa-facebook"></i> <span>فيسبوك</span></a></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> <span>الإعدادات</span></a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>تسجيل الخروج</span></a></li>
            </ul>
        </nav>
    </aside>

    <!-- المحتوى الرئيسي -->
    <main class="admin-main">
        <!-- رأس الصفحة -->
        <div class="admin-header">
            <h1><i class="fab fa-facebook"></i> إدارة إعلانات فيسبوك</h1>
            <div class="admin-user">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['admin_name'] ?? 'مدير'; ?></span>
            </div>
        </div>

        <!-- إحصائيات المصادر -->
        <div class="admin-section">
            <h2><i class="fas fa-chart-pie"></i> إحصائيات المصادر</h2>
            
            <div class="stats-cards">
                <?php 
                $sourceLabels = [
                    'website' => ['الموقع', '#2196F3'],
                    'facebook' => ['فيسبوك', '#1877F2'],
                    'instagram' => ['إنستجرام', '#E4405F'],
                    'whatsapp' => ['واتساب', '#25D366'],
                    'friend' => ['من صديق', '#FF9800'],
                    'other' => ['أخرى', '#9C27B0']
                ];
                
                foreach ($sourceStats as $stat):
                    $label = $sourceLabels[$stat['source']][0] ?? 'غير معروف';
                    $color = $sourceLabels[$stat['source']][1] ?? '#999';
                ?>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: <?php echo $color; ?>;">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $stat['count']; ?></h3>
                            <p><?php echo $label; ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- إعدادات فيسبوك -->
        <div class="admin-section">
            <h2><i class="fas fa-cog"></i> إعدادات فيسبوك</h2>
            
            <form class="ajax-form" action="api/save-facebook-settings.php" method="POST">
                <div class="form-group">
                    <label class="form-label">معرف تطبيق فيسبوك</label>
                    <input type="text" name="facebook_app_id" class="form-control" value="<?php echo FACEBOOK_APP_ID; ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">سر التطبيق</label>
                    <input type="password" name="facebook_app_secret" class="form-control" value="<?php echo FACEBOOK_APP_SECRET; ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">معرف البكسل</label>
                    <input type="text" name="facebook_pixel_id" class="form-control" value="<?php echo FACEBOOK_PIXEL_ID; ?>">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> حفظ الإعدادات
                </button>
            </form>
        </div>

        <!-- الحجوزات من فيسبوك -->
        <div class="admin-section">
            <h2><i class="fas fa-list"></i> آخر الحجوزات من فيسبوك</h2>
            
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>الهاتف</th>
                            <th>التاريخ والوقت</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($facebookBookings)): ?>
                            <?php foreach ($facebookBookings as $booking): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['phone_number']); ?></td>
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
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 20px;">
                                    <i class="fas fa-inbox"></i> لا توجد حجوزات من فيسبوك
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../assets/js/admin.js"></script>
</body>
</html>
