<?php
// admin/offers.php
require_once '../config/config.php';
require_once '../config/database.php';

// التحقق من تسجيل الدخول
if (!isLoggedIn()) {
    redirect('login.php');
}

$db = new Database();
$conn = $db->getConnection();

// الحصول على العروض
$query = "SELECT * FROM offers ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$offers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة العروض - مركز سبأ للمساج</title>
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
                <li><a href="offers.php" class="active"><i class="fas fa-gift"></i> <span>العروض</span></a></li>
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
            <h1><i class="fas fa-gift"></i> إدارة العروض</h1>
            <div class="admin-user">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['admin_name'] ?? 'مدير'; ?></span>
            </div>
        </div>

        <!-- قسم العروض -->
        <div class="admin-section">
            <h2><i class="fas fa-list"></i> جميع العروض</h2>
            
            <div style="margin-bottom: 20px;">
                <a href="manage-offers.php?new=1" class="btn btn-primary">
                    <i class="fas fa-plus"></i> إضافة عرض جديد
                </a>
            </div>

            <div class="table-responsive">
                <table class="admin-table data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>العنوان</th>
                            <th>المدة</th>
                            <th>السعر</th>
                            <th>الحالة</th>
                            <th>تاريخ الإنشاء</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($offers)): ?>
                            <?php foreach ($offers as $offer): ?>
                                <tr>
                                    <td><?php echo $offer['id']; ?></td>
                                    <td><?php echo htmlspecialchars($offer['title']); ?></td>
                                    <td><?php echo $offer['duration']; ?> دقيقة</td>
                                    <td><?php echo $offer['price']; ?> ريال</td>
                                    <td>
                                        <span class="status-badge" style="background: <?php echo $offer['is_active'] ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $offer['is_active'] ? '#155724' : '#721c24'; ?>;">
                                            <?php echo $offer['is_active'] ? 'نشط' : 'معطل'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('Y-m-d', strtotime($offer['created_at'])); ?></td>
                                    <td>
                                        <a href="manage-offers.php?id=<?php echo $offer['id']; ?>" class="btn-action btn-edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn-action btn-delete" data-url="api/delete-offer.php?id=<?php echo $offer['id']; ?>" data-name="<?php echo htmlspecialchars($offer['title']); ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 20px;">
                                    <i class="fas fa-inbox"></i> لا توجد عروض حتى الآن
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
