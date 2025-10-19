<?php
require_once 'config.php';
require_once 'functions.php';

// بيانات المستخدم الإداري
 $adminEmail = 'admin@example.com';
 $adminPassword = 'admin123'; // كلمة مرور مؤقتة، يمكنك تغييرها لاحقاً

// تحقق مما إذا كان المستخدم موجود بالفعل
 $existingAdmin = getAdminByEmail($adminEmail);

if ($existingAdmin) {
    echo "المستخدم الإداري موجود بالفعل!<br>";
    echo "البريد الإلكتروني: " . $existingAdmin['email'] . "<br>";
    
    // تحديث كلمة المرور
    $hashedPassword = password_hash($adminPassword, PASSWORD_DEFAULT);
    $updateStmt = $conn->prepare("UPDATE admin_users SET password = ? WHERE email = ?");
    $updateStmt->bind_param("ss", $hashedPassword, $adminEmail);
    
    if ($updateStmt->execute()) {
        echo "تم تحديث كلمة المرور بنجاح!<br>";
        echo "يمكنك الآن تسجيل الدخول باستخدام:<br>";
        echo "البريد الإلكتروني: " . $adminEmail . "<br>";
        echo "كلمة المرور: " . $adminPassword . "<br>";
        echo '<a href="admin_login.php">اذهب إلى صفحة تسجيل الدخول</a>';
    } else {
        echo "حدث خطأ أثناء تحديث كلمة المرور: " . $conn->error;
    }
} else {
    // إنشاء مستخدم إداري جديد
    $hashedPassword = password_hash($adminPassword, PASSWORD_DEFAULT);
    $insertStmt = $conn->prepare("INSERT INTO admin_users (email, password) VALUES (?, ?)");
    $insertStmt->bind_param("ss", $adminEmail, $hashedPassword);
    
    if ($insertStmt->execute()) {
        echo "تم إنشاء المستخدم الإداري بنجاح!<br>";
        echo "يمكنك الآن تسجيل الدخول باستخدام:<br>";
        echo "البريد الإلكتروني: " . $adminEmail . "<br>";
        echo "كلمة المرور: " . $adminPassword . "<br>";
        echo '<a href="admin_login.php">اذهب إلى صفحة تسجيل الدخول</a>';
    } else {
        echo "حدث خطأ أثناء إنشاء المستخدم الإداري: " . $conn->error;
    }
}
?>
