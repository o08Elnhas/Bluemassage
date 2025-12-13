<?php
// admin/login.php
require_once '../config/config.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = 'جميع الحقول مطلوبة';
    } else {
        require_once '../config/database.php';
        $db = new Database();
        $conn = $db->getConnection();
        
        $query = "SELECT * FROM admins WHERE username = :username AND is_active = 1";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // ملاحظة: يجب استخدام دالة password_hash() لتشفير كلمة المرور عند إدراجها في قاعدة البيانات
            // الكود هنا يفترض أن كلمة المرور مشفرة مسبقاً في قاعدة البيانات
            // كلمة المرور الافتراضية "admin123" يجب أن تكون مشفرة بـ bcrypt
            // لأغراض العرض، سنستخدم التحقق العادي مؤقتاً إذا لم تكن مشفرة، ولكن يجب التنبيه على المستخدم بتشفيرها.
            // في ملف database.sql، تم وضع '$2y$10$YourHashedPasswordHere' كقيمة افتراضية.
            
            // يجب على المستخدم استبدال 'admin123' بكلمة المرور المشفرة الصحيحة
            // هنا سنستخدم دالة password_verify() كما هو مقترح في النص الأصلي
            if (password_verify($password, $admin['password_hash'])) {
                // تحديث وقت آخر تسجيل دخول
                $updateQuery = "UPDATE admins SET last_login = NOW() WHERE id = :id";
                $updateStmt = $conn->prepare($updateQuery);
                $updateStmt->bindParam(':id', $admin['id']);
                $updateStmt->execute();
                
                // إنشاء الجلسة
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_name'] = $admin['full_name'];
                $_SESSION['admin_role'] = $admin['role'];
                $_SESSION['logged_in'] = true;
                
                redirect('dashboard.php');
            } else {
                $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
            }
        } else {
            $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - مركز سبأ للمساج</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            border: 1px solid #f5c6cb;
        }
        .btn-block {
            display: block;
            width: 100%;
        }
    </style>
</head>
<body class="login-container">
    <div class="login-box">
        <h2><i class="fas fa-spa"></i> مركز سبأ للمساج</h2>
        
        <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">اسم المستخدم</label>
                <input type="text" name="username" class="form-control" required autofocus>
            </div>
            
            <div class="form-group">
                <label class="form-label">كلمة المرور</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
            </button>
        </form>
        
        <div style="margin-top: 20px; text-align: center;">
            <a href="../index.php" style="color: #8B4513;">
                <i class="fas fa-home"></i> العودة للموقع الرئيسي
            </a>
        </div>
    </div>
</body>
</html>
