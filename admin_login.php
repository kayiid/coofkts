<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

// Check if admin is already logged in
if (isAdminLoggedIn()) {
    redirect('admin.php');
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    
    if (!empty($email) && !empty($password)) {
        $admin = getAdminByEmail($email);
        
        if ($admin) {
            // Verify password
            if (password_verify($password, $admin['password'])) {
                // Set session variables
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_email'] = $admin['email'];
                
                // Redirect to admin panel
                redirect('admin.php');
            } else {
                $error = 'كلمة المرور غير صحيحة';
            }
        } else {
            $error = 'البريد الإلكتروني غير موجود';
        }
    } else {
        $error = 'الرجاء إدخال البريد الإلكتروني وكلمة المرور';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>تسجيل الدخول - لوحة تحكم مقهى القهوة المميزة</title>
   <style>
       @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap');
       
       * {
           margin: 0;
           padding: 0;
           box-sizing: border-box;
           font-family: 'Tajawal', sans-serif;
       }
       
       body {
           background: linear-gradient(135deg, #F8F6F3 0%, #F0ECE5 100%);
           color: #333333;
           line-height: 1.6;
           min-height: 100vh;
           display: flex;
           align-items: center;
           justify-content: center;
       }
       
       .login-form {
           max-width: 420px;
           width: 100%;
           background: #FFFFFF;
           padding: 40px;
           border-radius: 20px;
           box-shadow: 0 8px 25px rgba(0,0,0,0.15);
           border: 1px solid rgba(212, 165, 116, 0.2);
           margin: 20px;
       }
       
       .login-title {
           text-align: center;
           margin-bottom: 35px;
           color: #4A0E0E;
           font-size: 28px;
           font-weight: 700;
       }
       
       .form-group {
           margin-bottom: 25px;
       }
       
       .form-group label {
           display: block;
           margin-bottom: 10px;
           font-weight: 600;
           color: #333333;
           font-size: 16px;
       }
       
       .form-control {
           width: 100%;
           padding: 15px 20px;
           border: 2px solid #E5E2DD;
           border-radius: 12px;
           font-size: 16px;
           transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
           background: #FFFFFF;
       }
       
       .form-control:focus {
           outline: none;
           border-color: #D4A574;
           box-shadow: 0 0 0 3px rgba(212, 165, 116, 0.1);
       }
       
       .btn {
           background: linear-gradient(135deg, #4A0E0E 0%, #7A2C2C 100%);
           color: #FFFFFF;
           border: none;
           padding: 15px 25px;
           border-radius: 12px;
           font-size: 16px;
           font-weight: 600;
           cursor: pointer;
           transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
           box-shadow: 0 4px 15px rgba(0,0,0,0.1);
           width: 100%;
           display: flex;
           align-items: center;
           justify-content: center;
       }
       
       .btn:hover {
           transform: translateY(-2px);
           box-shadow: 0 8px 25px rgba(0,0,0,0.15);
       }
       
       .error-message {
           background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
           color: #721c24;
           padding: 15px 20px;
           border-radius: 12px;
           margin-bottom: 20px;
           border: 1px solid #f5c6cb;
           text-align: center;
       }
       
       .success-message {
           background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
           color: #155724;
           padding: 15px 20px;
           border-radius: 12px;
           margin-bottom: 20px;
           border: 1px solid #c3e6cb;
           text-align: center;
       }
       
       .back-to-site {
           text-align: center;
           margin-top: 20px;
       }
       
       .back-to-site a {
           color: #4A0E0E;
           text-decoration: none;
           font-weight: 600;
           transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
       }
       
       .back-to-site a:hover {
           color: #7A2C2C;
       }
       
       .setup-admin {
           background: #f8f9fa;
           border: 1px solid #dee2e6;
           border-radius: 8px;
           padding: 15px;
           margin-bottom: 20px;
           text-align: center;
       }
       
       .setup-admin a {
           display: inline-block;
           background: #28a745;
           color: white;
           padding: 8px 15px;
           border-radius: 5px;
           text-decoration: none;
           margin-top: 10px;
       }
   </style>
</head>
<body>
   <div class="login-form">
       <h2 class="login-title">تسجيل الدخول</h2>
       
       <?php if (isset($error)): ?>
       <div class="error-message">
           <?php echo $error; ?>
       </div>
       <?php endif; ?>
       
       <!-- Setup Admin Link -->
       <div class="setup-admin">
           <p>إذا لم يكن لديك حساب مسؤول، يمكنك إنشاء حساب جديد هنا:</p>
           <a href="setup_admin.php">إنشاء حساب مسؤول</a>
       </div>
       
       <form method="post">
           <div class="form-group">
               <label for="email">البريد الإلكتروني</label>
               <input type="email" id="email" name="email" class="form-control" placeholder="أدخل بريدك الإلكتروني" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
           </div>
           
           <div class="form-group">
               <label for="password">كلمة المرور</label>
               <input type="password" id="password" name="password" class="form-control" placeholder="أدخل كلمة المرور" required>
           </div>
           
           <button type="submit" class="btn">
               <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 8px;">
                   <path d="m15 3 6 6-6 6"></path>
                   <path d="M10 21V7"></path>
                   <path d="M21 9H10"></path>
               </svg>
               تسجيل الدخول
           </button>
       </form>
       
       <div class="back-to-site">
           <a href="index.php">العودة إلى الموقع</a>
       </div>
   </div>
</body>
</html>