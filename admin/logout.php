<?php
// admin/logout.php
require_once '../config/config.php';

// تدمير الجلسة
session_destroy();

// إعادة التوجيه إلى صفحة تسجيل الدخول
redirect('login.php');
?>
