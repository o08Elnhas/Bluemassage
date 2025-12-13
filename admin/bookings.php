<?php
// admin/bookings.php
require_once '../config/config.php';
require_once '../config/database.php';

// التحقق من تسجيل الدخول
if (!isLoggedIn()) {
    redirect('login.php');
}

$db = new Database();
$conn = $db->getConnection();

// الحصول على الحجوزات
$query = "SELECT b.*, o.title as offer_title FROM bookings b 
          LEFT JOIN offers o ON b.offer_id = o.id 
          ORDER BY b.created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الحجوزات - مركز سبأ للمساج</title>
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
                <li><a href="bookings.php" class="active"><i class="fas fa-calendar"></i> <span>الحجوزات</span></a></li>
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
            <h1><i class="fas fa-calendar"></i> إدارة الحجوزات</h1>
            <div class="admin-user">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['admin_name'] ?? 'مدير'; ?></span>
            </div>
        </div>

        <!-- قسم الحجوزات -->
        <div class="admin-section">
            <h2><i class="fas fa-list"></i> جميع الحجوزات</h2>
            
            <div class="table-responsive">
                <table class="admin-table data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الاسم</th>
                            <th>الهاتف</th>
                            <th>الخدمة</th>
                            <th>التاريخ والوقت</th>
                            <th>المصدر</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($bookings)): ?>
                            <?php foreach ($bookings as $booking): ?>
                                <tr>
                                    <td><?php echo $booking['id']; ?></td>
                                    <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                                    <td>
                                        <a href="tel:<?php echo htmlspecialchars($booking['phone_number']); ?>">
                                            <?php echo htmlspecialchars($booking['phone_number']); ?>
                                        </a>
                                    </td>
                                    <td><?php echo htmlspecialchars($booking['offer_title'] ?? 'غير محدد'); ?></td>
                                    <td><?php echo date('Y-m-d H:i', strtotime($booking['booking_date'] . ' ' . $booking['booking_time'])); ?></td>
                                    <td>
                                        <?php 
                                        $sourceLabels = [
                                            'website' => 'الموقع',
                                            'facebook' => 'فيسبوك',
                                            'instagram' => 'إنستجرام',
                                            'whatsapp' => 'واتساب',
                                            'friend' => 'من صديق',
                                            'other' => 'أخرى'
                                        ];
                                        echo $sourceLabels[$booking['source']] ?? 'غير معروف';
                                        ?>
                                    </td>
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
                                        <a href="manage-bookings.php?id=<?php echo $booking['id']; ?>&edit=1" class="btn-action btn-edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn-action btn-delete" data-url="api/delete-booking.php?id=<?php echo $booking['id']; ?>" data-name="<?php echo htmlspecialchars($booking['customer_name']); ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 20px;">
                                    <i class="fas fa-inbox"></i> لا توجد حجوزات حتى الآن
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
