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
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-home"></i> <span>الرئيسية</span>
                </a>
                <a href="bookings.php" class="nav-link active">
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
                <h1><i class="fas fa-calendar"></i> إدارة الحجوزات</h1>
            </div>

            <!-- Bookings Section -->
            <div class="admin-section">
                <h2><i class="fas fa-list"></i> جميع الحجوزات</h2>
                
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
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
                                            <a href="manage-bookings.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-info" title="عرض">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="manage-bookings.php?id=<?php echo $booking['id']; ?>&edit=1" class="btn btn-sm btn-warning" title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger btn-delete" 
                                                    data-url="api/delete-booking.php?id=<?php echo $booking['id']; ?>" 
                                                    data-name="<?php echo htmlspecialchars($booking['customer_name']); ?>"
                                                    title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-inbox"></i> لا توجد حجوزات حتى الآن
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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
                    <p>سيتم حذف حجز <strong id="deleteItemName"></strong> ولا يمكن التراجع عن هذا الإجراء</p>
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

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Custom Admin JS -->
    <script src="../assets/js/admin.js"></script>
</body>
</html>
