<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

// Check if admin is logged in
if (!isAdminLoggedIn()) {
    redirect('admin_login.php');
}

// Get settings
 $logoImage = getSetting('logo');
 $primaryBrown = getSetting('primary_brown');
 $lightBrown = getSetting('light_brown');
 $accentGold = getSetting('accent_gold');
 $lightBg = getSetting('light_bg');
 $textDark = getSetting('text_dark');

// Get admin data
 $adminId = $_SESSION['admin_id'];
 $admin = getAdminById($adminId);

// Get sections and products
 $sections = getSections();
 $products = getProducts();
 $socialMedia = getSocialMedia();

// Current tab
 $currentTab = isset($_GET['tab']) ? $_GET['tab'] : 'sections';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle section operations
    if (isset($_POST['add_section'])) {
        $name = sanitizeInput($_POST['section_name']);
        if (!empty($name)) {
            if (addSection($name)) {
                $_SESSION['success'] = 'تم إضافة القسم بنجاح';
                redirect('admin.php?tab=sections');
            } else {
                $_SESSION['error'] = 'حدث خطأ أثناء إضافة القسم';
            }
        }
    } elseif (isset($_POST['update_section'])) {
        $id = intval($_POST['section_id']);
        $name = sanitizeInput($_POST['section_name']);
        if (!empty($name)) {
            if (updateSection($id, $name)) {
                $_SESSION['success'] = 'تم تحديث القسم بنجاح';
                redirect('admin.php?tab=sections');
            } else {
                $_SESSION['error'] = 'حدث خطأ أثناء تحديث القسم';
            }
        }
    } elseif (isset($_POST['delete_section'])) {
        $id = intval($_POST['section_id']);
        if (deleteSection($id)) {
            $_SESSION['success'] = 'تم حذف القسم بنجاح';
            redirect('admin.php?tab=sections');
        } else {
            $_SESSION['error'] = 'حدث خطأ أثناء حذف القسم';
        }
    }
    
    // Handle product operations
    elseif (isset($_POST['add_product'])) {
        $name = sanitizeInput($_POST['product_name']);
        $price = floatval($_POST['product_price']);
        
        // تعديل هنا للتعامل مع القسم الفارغ
        $sectionId = !empty($_POST['product_section']) ? intval($_POST['product_section']) : null;
        
        $image = '';
        
        // Handle image upload
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'uploads/products/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileName = time() . '_' . basename($_FILES['product_image']['name']);
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $targetPath)) {
                $image = $targetPath;
            }
        }
        
        if (!empty($name) && $price > 0 && !empty($image)) {
            if (addProduct($name, $price, $sectionId, $image)) {
                $_SESSION['success'] = 'تم إضافة المنتج بنجاح';
                redirect('admin.php?tab=products');
            } else {
                $_SESSION['error'] = 'حدث خطأ أثناء إضافة المنتج';
            }
        } else {
            $_SESSION['error'] = 'يرجى ملء جميع الحقول المطلوبة وتحميل صورة المنتج';
        }
    } elseif (isset($_POST['update_product'])) {
        $id = intval($_POST['product_id']);
        $name = sanitizeInput($_POST['product_name']);
        $price = floatval($_POST['product_price']);
        
        // تعديل هنا للتعامل مع القسم الفارغ
        $sectionId = !empty($_POST['product_section']) ? intval($_POST['product_section']) : null;
        
        $image = getProductById($id)['image']; // Keep existing image by default
        
        // Handle image upload if new image is provided
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'uploads/products/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileName = time() . '_' . basename($_FILES['product_image']['name']);
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $targetPath)) {
                // Delete old image if exists
                if (!empty($image) && file_exists($image)) {
                    unlink($image);
                }
                $image = $targetPath;
            }
        }
        
        if (!empty($name) && $price > 0 && !empty($image)) {
            if (updateProduct($id, $name, $price, $sectionId, $image)) {
                $_SESSION['success'] = 'تم تحديث المنتج بنجاح';
                redirect('admin.php?tab=products');
            } else {
                $_SESSION['error'] = 'حدث خطأ أثناء تحديث المنتج';
            }
        } else {
            $_SESSION['error'] = 'يرجى ملء جميع الحقول المطلوبة وتحميل صورة المنتج';
        }
    } elseif (isset($_POST['delete_product'])) {
        $id = intval($_POST['product_id']);
        $product = getProductById($id);
        
        if ($product && deleteProduct($id)) {
            // Delete product image if exists
            if (!empty($product['image']) && file_exists($product['image'])) {
                unlink($product['image']);
            }
            
            $_SESSION['success'] = 'تم حذف المنتج بنجاح';
            redirect('admin.php?tab=products');
        } else {
            $_SESSION['error'] = 'حدث خطأ أثناء حذف المنتج';
        }
    }
    
    // Handle social media operations
    elseif (isset($_POST['add_social'])) {
        $platform = sanitizeInput($_POST['social_platform']);
        $url = sanitizeInput($_POST['social_url']);
        
        if (!empty($platform) && !empty($url)) {
            $formattedUrl = formatUrl($platform, $url);
            if (addSocialMedia($platform, $formattedUrl)) {
                $_SESSION['success'] = 'تم إضافة وسيلة التواصل الاجتماعي بنجاح';
                redirect('admin.php?tab=social');
            } else {
                $_SESSION['error'] = 'حدث خطأ أثناء إضافة وسيلة التواصل الاجتماعي';
            }
        } else {
            $_SESSION['error'] = 'يرجى ملء جميع الحقول المطلوبة';
        }
    } elseif (isset($_POST['update_social'])) {
        $id = intval($_POST['social_id']);
        $platform = sanitizeInput($_POST['social_platform']);
        $url = sanitizeInput($_POST['social_url']);
        
        if (!empty($platform) && !empty($url)) {
            $formattedUrl = formatUrl($platform, $url);
            if (updateSocialMedia($id, $platform, $formattedUrl)) {
                $_SESSION['success'] = 'تم تحديث وسيلة التواصل الاجتماعي بنجاح';
                redirect('admin.php?tab=social');
            } else {
                $_SESSION['error'] = 'حدث خطأ أثناء تحديث وسيلة التواصل الاجتماعي';
            }
        } else {
            $_SESSION['error'] = 'يرجى ملء جميع الحقول المطلوبة';
        }
    } elseif (isset($_POST['delete_social'])) {
        $id = intval($_POST['social_id']);
        if (deleteSocialMedia($id)) {
            $_SESSION['success'] = 'تم حذف وسيلة التواصل الاجتماعي بنجاح';
            redirect('admin.php?tab=social');
        } else {
            $_SESSION['error'] = 'حدث خطأ أثناء حذف وسيلة التواصل الاجتماعي';
        }
    }
    
    // Handle color settings
    elseif (isset($_POST['update_colors'])) {
        $colors = [
            'primary_brown' => sanitizeInput($_POST['primary_brown']),
            'light_brown' => sanitizeInput($_POST['light_brown']),
            'accent_gold' => sanitizeInput($_POST['accent_gold']),
            'light_bg' => sanitizeInput($_POST['light_bg']),
            'text_dark' => sanitizeInput($_POST['text_dark'])
        ];
        
        $success = true;
        foreach ($colors as $key => $value) {
            if (!updateSetting($key, $value)) {
                $success = false;
                break;
            }
        }
        
        if ($success) {
            $_SESSION['success'] = 'تم تحديث الألوان بنجاح';
            redirect('admin.php?tab=colors');
        } else {
            $_SESSION['error'] = 'حدث خطأ أثناء تحديث الألوان';
        }
    } elseif (isset($_POST['reset_colors'])) {
        $defaultColors = [
            'primary_brown' => '#4A0E0E',
            'light_brown' => '#7A2C2C',
            'accent_gold' => '#D4A574',
            'light_bg' => '#F8F6F3',
            'text_dark' => '#333333'
        ];
        
        $success = true;
        foreach ($defaultColors as $key => $value) {
            if (!updateSetting($key, $value)) {
                $success = false;
                break;
            }
        }
        
        if ($success) {
            $_SESSION['success'] = 'تم استعادة الألوان الافتراضية بنجاح';
            redirect('admin.php?tab=colors');
        } else {
            $_SESSION['error'] = 'حدث خطأ أثناء استعادة الألوان الافتراضية';
        }
    }
    
    // Handle logo update
    elseif (isset($_POST['update_logo'])) {
        if (isset($_FILES['logo_image']) && $_FILES['logo_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileName = 'logo_' . time() . '.' . pathinfo($_FILES['logo_image']['name'], PATHINFO_EXTENSION);
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['logo_image']['tmp_name'], $targetPath)) {
                // Delete old logo if exists
                $oldLogo = getSetting('logo');
                if (!empty($oldLogo) && file_exists($oldLogo)) {
                    unlink($oldLogo);
                }
                
                if (updateSetting('logo', $targetPath)) {
                    $_SESSION['success'] = 'تم تحديث الشعار بنجاح';
                    redirect('admin.php?tab=logo');
                } else {
                    $_SESSION['error'] = 'حدث خطأ أثناء تحديث الشعار';
                }
            } else {
                $_SESSION['error'] = 'حدث خطأ أثناء رفع الشعار';
            }
        } else {
            $_SESSION['error'] = 'يرجى اختيار صورة للشعار';
        }
    }
    
    // Handle settings update
    elseif (isset($_POST['change_email'])) {
        $newEmail = sanitizeInput($_POST['admin_email']);
        
        if (!empty($newEmail) && filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            if (updateAdminEmail($adminId, $newEmail)) {
                $_SESSION['success'] = 'تم تحديث البريد الإلكتروني بنجاح';
                redirect('admin.php?tab=settings');
            } else {
                $_SESSION['error'] = 'حدث خطأ أثناء تحديث البريد الإلكتروني';
            }
        } else {
            $_SESSION['error'] = 'يرجى إدخال بريد إلكتروني صحيح';
        }
    } elseif (isset($_POST['change_password'])) {
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];
        
        if (!empty($currentPassword) && !empty($newPassword) && !empty($confirmPassword)) {
            if (password_verify($currentPassword, $admin['password'])) {
                if ($newPassword === $confirmPassword) {
                    if (strlen($newPassword) >= 6) {
                        if (updateAdminPassword($adminId, $newPassword)) {
                            $_SESSION['success'] = 'تم تغيير كلمة المرور بنجاح';
                            redirect('admin.php?tab=settings');
                        } else {
                            $_SESSION['error'] = 'حدث خطأ أثناء تغيير كلمة المرور';
                        }
                    } else {
                        $_SESSION['error'] = 'يجب أن تكون كلمة المرور 6 أحرف على الأقل';
                    }
                } else {
                    $_SESSION['error'] = 'كلمة المرور الجديدة وتأكيدها غير متطابقين';
                }
            } else {
                $_SESSION['error'] = 'كلمة المرور الحالية غير صحيحة';
            }
        } else {
            $_SESSION['error'] = 'يرجى ملء جميع الحقول';
        }
    }
    
    // Handle logout
    elseif (isset($_POST['logout'])) {
        session_destroy();
        redirect('admin_login.php');
    }
}

// Function to get admin by ID
function getAdminById($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM admin_users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>لوحة تحكم مقهى القهوة المميزة</title>
   <style>
       @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap');
       
       :root {
           --primary-brown: <?php echo $primaryBrown ?: '#4A0E0E'; ?>;
           --light-brown: <?php echo $lightBrown ?: '#7A2C2C'; ?>;
           --accent-gold: <?php echo $accentGold ?: '#D4A574'; ?>;
           --light-bg: <?php echo $lightBg ?: '#F8F6F3'; ?>;
           --white: #FFFFFF;
           --text-dark: <?php echo $textDark ?: '#333333'; ?>;
           --shadow: 0 8px 25px rgba(0,0,0,0.15);
           --shadow-light: 0 4px 15px rgba(0,0,0,0.1);
           --radius: 15px;
           --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
       }
       
       * {
           margin: 0;
           padding: 0;
           box-sizing: border-box;
           font-family: 'Tajawal', sans-serif;
       }
       
       body {
           background: linear-gradient(135deg, var(--light-bg) 0%, #F0ECE5 100%);
           color: var(--text-dark);
           line-height: 1.6;
           overflow-x: hidden;
           min-height: 100vh;
       }
       
       .container {
           max-width: 1200px;
           margin: 0 auto;
           padding: 0 20px;
       }
       
       /* Header Styles */
       .header {
           background: linear-gradient(135deg, var(--primary-brown) 0%, var(--light-brown) 100%);
           padding: 25px 0;
           text-align: center;
           box-shadow: var(--shadow);
           margin-bottom: 30px;
       }
       
       .header h1 {
           color: var(--white);
           font-size: 28px;
           font-weight: 700;
       }
       
       /* Admin Panel Styles */
       .admin-panel {
           background: var(--white);
           border-radius: var(--radius);
           margin: 0 20px 30px;
           box-shadow: var(--shadow);
           overflow: hidden;
       }
       
       .admin-header {
           background: linear-gradient(135deg, var(--primary-brown) 0%, var(--light-brown) 100%);
           color: var(--white);
           padding: 25px 30px;
           display: flex;
           justify-content: space-between;
           align-items: center;
       }
       
       .admin-title {
           font-size: 26px;
           font-weight: 700;
       }
       
       .logout-btn {
           background: rgba(255,255,255,0.2);
           color: var(--white);
           border: none;
           padding: 12px 20px;
           border-radius: 25px;
           cursor: pointer;
           font-weight: 500;
           transition: var(--transition);
           backdrop-filter: blur(10px);
       }
       
       .logout-btn:hover {
           background: rgba(255,255,255,0.3);
           transform: translateY(-2px);
       }
       
       .admin-tabs {
           display: flex;
           background: #F8F6F3;
           border-bottom: 1px solid #E5E2DD;
           overflow-x: auto;
           -webkit-overflow-scrolling: touch;
       }
       
       .admin-tab {
           flex: 1;
           padding: 18px 15px;
           background: none;
           border: none;
           font-size: 16px;
           font-weight: 600;
           color: var(--text-dark);
           cursor: pointer;
           border-bottom: 3px solid transparent;
           transition: var(--transition);
           white-space: nowrap;
       }
       
       .admin-tab:hover {
           background: rgba(212, 165, 116, 0.1);
       }
       
       .admin-tab.active {
           color: var(--primary-brown);
           border-bottom-color: var(--accent-gold);
           background: var(--white);
       }
       
       .tab-content {
           display: none;
           padding: 30px;
       }
       
       .tab-content.active {
           display: block;
       }
       
       /* Form Styles */
       .form-group {
           margin-bottom: 25px;
       }
       
       .form-group label {
           display: block;
           margin-bottom: 10px;
           font-weight: 600;
           color: var(--text-dark);
           font-size: 16px;
       }
       
       .form-control {
           width: 100%;
           padding: 15px 20px;
           border: 2px solid #E5E2DD;
           border-radius: 12px;
           font-size: 16px;
           transition: var(--transition);
           background: var(--white);
       }
       
       .form-control:focus {
           outline: none;
           border-color: var(--accent-gold);
           box-shadow: 0 0 0 3px rgba(212, 165, 116, 0.1);
       }
       
       .color-input-group {
           display: flex;
           align-items: center;
           gap: 15px;
       }
       
       .color-input {
           width: 60px;
           height: 60px;
           border: none;
           border-radius: 12px;
           cursor: pointer;
           box-shadow: var(--shadow-light);
           transition: var(--transition);
       }
       
       .color-input:hover {
           transform: scale(1.05);
       }
       
       .color-label {
           flex: 1;
           padding: 15px 20px;
           background: var(--light-bg);
           border-radius: 12px;
           font-weight: 600;
           text-align: center;
       }
       
       .btn {
           background: linear-gradient(135deg, var(--primary-brown) 0%, var(--light-brown) 100%);
           color: var(--white);
           border: none;
           padding: 15px 25px;
           border-radius: 12px;
           font-size: 16px;
           font-weight: 600;
           cursor: pointer;
           transition: var(--transition);
           box-shadow: var(--shadow-light);
       }
       
       .btn:hover {
           transform: translateY(-2px);
           box-shadow: var(--shadow);
       }
       
       .btn-secondary {
           background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
       }
       
       .btn-danger {
           background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
       }
       
       .btn-success {
           background: linear-gradient(135deg, #28a745 0%, #218838 100%);
       }
       
       /* Table Styles */
       .table-container {
           background: var(--white);
           border-radius: var(--radius);
           overflow: hidden;
           box-shadow: var(--shadow-light);
           margin-top: 25px;
       }
       
       .table {
           width: 100%;
           border-collapse: collapse;
       }
       
       .table th {
           background: linear-gradient(135deg, var(--light-brown) 0%, var(--primary-brown) 100%);
           color: var(--white);
           padding: 18px 15px;
           text-align: right;
           font-weight: 600;
           font-size: 16px;
       }
       
       .table td {
           padding: 15px;
           text-align: right;
           border-bottom: 1px solid #F0ECE5;
           vertical-align: middle;
       }
       
       .table tr:hover {
           background: rgba(212, 165, 116, 0.05);
       }
       
       .table-actions {
           display: flex;
           gap: 8px;
           justify-content: center;
       }
       
       .btn-sm {
           padding: 8px 15px;
           font-size: 14px;
           border-radius: 8px;
       }
       
       /* Image Upload */
       .image-upload {
           position: relative;
           width: 180px;
           height: 180px;
           border: 3px dashed var(--accent-gold);
           border-radius: var(--radius);
           display: flex;
           align-items: center;
           justify-content: center;
           cursor: pointer;
           margin: 0 auto 20px;
           overflow: hidden;
           transition: var(--transition);
           background: var(--light-bg);
       }
       
       .image-upload:hover {
           border-color: var(--primary-brown);
           background: rgba(212, 165, 116, 0.1);
       }
       
       .image-upload img {
           max-width: 100%;
           max-height: 100%;
           object-fit: cover;
           border-radius: 8px;
       }
       
       .image-upload input[type="file"] {
           position: absolute;
           width: 100%;
           height: 100%;
           top: 0;
           right: 0;
           opacity: 0;
           cursor: pointer;
       }
       
       .upload-text {
           color: var(--text-dark);
           text-align: center;
           font-size: 14px;
           font-weight: 500;
       }
       
       /* Form Actions */
       .form-actions {
           display: flex;
           gap: 15px;
           flex-wrap: wrap;
           margin-top: 25px;
       }
       
       .form-actions .btn {
           flex: 1;
           min-width: 120px;
       }
       
       /* Success/Error Messages */
       .message {
           padding: 15px 20px;
           border-radius: 12px;
           margin-bottom: 20px;
           font-weight: 500;
       }
       
       .message.success {
           background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
           color: #155724;
           border: 1px solid #c3e6cb;
       }
       
       .message.error {
           background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
           color: #721c24;
           border: 1px solid #f5c6cb;
       }
       
       /* Edit Form Styles */
       .edit-form {
           background: #f8f9fa;
           border-radius: 12px;
           padding: 20px;
           margin-bottom: 20px;
           border: 1px solid #e9ecef;
       }
       
       .edit-form .form-group {
           margin-bottom: 15px;
       }
       
       .edit-form .form-control {
           padding: 10px 15px;
           font-size: 14px;
       }
       
       .edit-form .btn {
           padding: 8px 15px;
           font-size: 14px;
       }
       
       .edit-form .form-actions {
           margin-top: 15px;
           gap: 10px;
       }
       
       .edit-form .image-upload {
           width: 120px;
           height: 120px;
           margin: 0 0 15px 0;
       }
       
       /* Responsive */
       @media (max-width: 768px) {
           .container {
               padding: 0 15px;
           }
           
           .admin-panel {
               margin: 0 10px;
           }
           
           .admin-header {
               padding: 15px 20px;
           }
           
           .admin-title {
               font-size: 22px;
           }
           
           .admin-tab {
               padding: 12px 8px;
               font-size: 14px;
           }
           
           .tab-content {
               padding: 20px 15px;
           }
           
           .table-container {
               overflow-x: auto;
               -webkit-overflow-scrolling: touch;
           }
           
           .table {
               min-width: 600px;
           }
           
           .form-actions {
               flex-direction: column;
           }
           
           .form-actions .btn {
               width: 100%;
               margin-bottom: 10px;
           }
           
           .table-actions {
               flex-direction: column;
               gap: 5px;
           }
           
           .btn-sm {
               padding: 6px 12px;
               font-size: 12px;
           }
       }
       
       @media (max-width: 480px) {
           .tab-content {
               padding: 20px;
           }
           
           .admin-panel {
               margin: 0 5px;
           }
           
           .admin-header {
               padding: 12px 15px;
               flex-direction: column;
               gap: 10px;
           }
           
           .admin-title {
               font-size: 20px;
           }
           
           .logout-btn {
               width: 100%;
               padding: 10px;
               justify-content: center;
           }
           
           .admin-tabs {
               overflow-x: auto;
               -webkit-overflow-scrolling: touch;
           }
           
           .admin-tab {
               min-width: 100px;
           }
           
           .tab-content {
               padding: 15px 10px;
           }
           
           /* تحسين الجداول للشاشات الصغيرة جداً */
           .table th, .table td {
               padding: 10px 5px;
               font-size: 14px;
           }
           
           .table th {
               font-size: 12px;
           }
           
           /* تحسين الأزرار في الجداول */
           .table-actions {
               flex-direction: row;
               justify-content: center;
           }
           
           .btn-sm {
               padding: 5px 10px;
               font-size: 12px;
           }
           
           /* تحسين نموذج التعديل للشاشات الصغيرة */
           .edit-form {
               padding: 15px;
           }
           
           .edit-form .form-group {
               margin-bottom: 10px;
           }
       }
   </style>
</head>
<body>
   <div class="header">
       <div class="container">
           <h1>لوحة تحكم مقهى القهوة المميزة</h1>
       </div>
   </div>
   
   <div class="container">
       <div class="admin-panel">
           <div class="admin-header">
               <h1 class="admin-title">لوحة التحكم</h1>
               <form method="post">
                   <button type="submit" name="logout" class="logout-btn">
                       <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 8px;">
                           <path d="m9 21 6-6-6-6"></path>
                           <path d="M20 12H10"></path>
                           <path d="M6 4v16"></path>
                       </svg>
                       تسجيل الخروج
                   </button>
               </form>
           </div>
           
           <div class="admin-tabs">
               <button class="admin-tab <?php echo ($currentTab === 'sections') ? 'active' : ''; ?>" onclick="window.location.href='admin.php?tab=sections'">الأقسام</button>
               <button class="admin-tab <?php echo ($currentTab === 'products') ? 'active' : ''; ?>" onclick="window.location.href='admin.php?tab=products'">المنتجات</button>
               <button class="admin-tab <?php echo ($currentTab === 'social') ? 'active' : ''; ?>" onclick="window.location.href='admin.php?tab=social'">منصاتي</button>
               <button class="admin-tab <?php echo ($currentTab === 'colors') ? 'active' : ''; ?>" onclick="window.location.href='admin.php?tab=colors'">الألوان</button>
               <button class="admin-tab <?php echo ($currentTab === 'logo') ? 'active' : ''; ?>" onclick="window.location.href='admin.php?tab=logo'">الشعار</button>
               <button class="admin-tab <?php echo ($currentTab === 'settings') ? 'active' : ''; ?>" onclick="window.location.href='admin.php?tab=settings'">الإعدادات</button>
           </div>
           
           <!-- Display success/error messages -->
           <?php if (isset($_SESSION['success'])): ?>
           <div class="message success">
               <?php 
               echo $_SESSION['success'];
               unset($_SESSION['success']);
               ?>
           </div>
           <?php endif; ?>
           
           <?php if (isset($_SESSION['error'])): ?>
           <div class="message error">
               <?php 
               echo $_SESSION['error'];
               unset($_SESSION['error']);
               ?>
           </div>
           <?php endif; ?>
           
           <!-- Sections Tab -->
           <div class="tab-content <?php echo ($currentTab === 'sections') ? 'active' : ''; ?>" id="sections-tab">
               <h2 class="mb-20">إدارة الأقسام</h2>
               
               <form method="post">
                   <div class="form-group">
                       <label for="section-name-input">اسم القسم</label>
                       <input type="text" id="section-name-input" name="section_name" class="form-control" placeholder="أدخل اسم القسم الجديد" required>
                   </div>
                   
                   <div class="form-actions">
                       <button type="submit" name="add_section" class="btn">
                           <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 8px;">
                               <line x1="12" y1="5" x2="12" y2="19"></line>
                               <line x1="5" y1="12" x2="19" y2="12"></line>
                           </svg>
                           إضافة قسم
                       </button>
                   </div>
               </form>
               
               <div class="table-container">
                   <table class="table">
                       <thead>
                           <tr>
                               <th>الرقم</th>
                               <th>اسم القسم</th>
                               <th>عدد المنتجات</th>
                               <th>الإجراءات</th>
                           </tr>
                       </thead>
                       <tbody>
                           <?php foreach ($sections as $section): ?>
                           <?php 
                           $productCount = 0;
                           foreach ($products as $product) {
                               if ($product['section_id'] == $section['id']) {
                                   $productCount++;
                               }
                           }
                           ?>
                           <tr>
                               <td><strong><?php echo $section['id']; ?></strong></td>
                               <td><?php echo $section['name']; ?></td>
                               <td><span style="background: var(--accent-gold); color: white; padding: 4px 8px; border-radius: 20px; font-size: 12px; font-weight: 600;"><?php echo $productCount; ?></span></td>
                               <td>
                                   <div class="table-actions">
                                       <button type="button" class="btn btn-secondary btn-sm" onclick="toggleEditForm('section-<?php echo $section['id']; ?>')">
                                           <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                               <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                               <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                           </svg>
                                           تعديل
                                       </button>
                                       <form method="post" style="display: inline;" onsubmit="return confirm('هل أنت متأكد من حذف هذا القسم؟ سيتم فصل المنتجات المرتبطة به عن القسم.')">
                                           <input type="hidden" name="section_id" value="<?php echo $section['id']; ?>">
                                           <button type="submit" name="delete_section" class="btn btn-danger btn-sm">
                                               <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                   <polyline points="3,6 5,6 21,6"></polyline>
                                                   <path d="m19,6v14a2,2,0,0,1-2,2H7a2,2 0 0 1-2-2V6m3,0V4a2,2 0 0 1,2-2h4a2,2 0 0 1,2,2V6"></path>
                                               </svg>
                                               حذف
                                           </button>
                                       </form>
                                   </div>
                               </td>
                           </tr>
                           <tr id="edit-form-section-<?php echo $section['id']; ?>" style="display: none;">
                               <td colspan="4">
                                   <form method="post" class="edit-form">
                                       <input type="hidden" name="section_id" value="<?php echo $section['id']; ?>">
                                       
                                       <div class="form-group">
                                           <label>اسم القسم</label>
                                           <input type="text" name="section_name" class="form-control" value="<?php echo $section['name']; ?>" required>
                                       </div>
                                       
                                       <div class="form-actions">
                                           <button type="submit" name="update_section" class="btn btn-success">
                                               <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 5px;">
                                                   <polyline points="20,6 9,17 4,12"></polyline>
                                               </svg>
                                               حفظ التغييرات
                                           </button>
                                           <button type="button" class="btn btn-secondary" onclick="toggleEditForm('section-<?php echo $section['id']; ?>')">
                                               <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 5px;">
                                                   <line x1="18" y1="6" x2="6" y2="18"></line>
                                                   <line x1="6" y1="6" x2="18" y2="18"></line>
                                               </svg>
                                               إلغاء
                                           </button>
                                       </div>
                                   </form>
                               </td>
                           </tr>
                           <?php endforeach; ?>
                       </tbody>
                   </table>
               </div>
           </div>
           
           <!-- Products Tab -->
           <div class="tab-content <?php echo ($currentTab === 'products') ? 'active' : ''; ?>" id="products-tab">
               <h2 class="mb-20">إدارة المنتجات</h2>
               
               <form method="post" enctype="multipart/form-data">
                   <div class="form-group">
                       <label for="product-name-input">اسم المنتج</label>
                       <input type="text" id="product-name-input" name="product_name" class="form-control" placeholder="أدخل اسم المنتج" required>
                   </div>
                   
                   <div class="form-group">
                       <label for="product-price-input">السعر (ريال سعودي)</label>
                       <input type="number" id="product-price-input" name="product_price" class="form-control" placeholder="أدخل السعر" step="0.01" min="0" required>
                   </div>
                   
                   <div class="form-group">
                       <label for="product-section-input">القسم</label>
                       <select id="product-section-input" name="product_section" class="form-control">
                           <option value="">بدون قسم</option>
                           <?php foreach ($sections as $section): ?>
                           <option value="<?php echo $section['id']; ?>"><?php echo $section['name']; ?></option>
                           <?php endforeach; ?>
                       </select>
                   </div>
                   
                   <div class="form-group">
                       <label>صورة المنتج</label>
                       <div class="image-upload">
                           <input type="file" id="product-image-input" name="product_image" accept="image/*" required>
                           <div class="upload-text">انقر لرفع الصورة</div>
                       </div>
                   </div>
                   
                   <div class="form-actions">
                       <button type="submit" name="add_product" class="btn">
                           <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 8px;">
                               <line x1="12" y1="5" x2="12" y2="19"></line>
                               <line x1="5" y1="12" x2="19" y2="12"></line>
                           </svg>
                           إضافة منتج
                       </button>
                   </div>
               </form>
               
               <div class="table-container">
                   <table class="table">
                       <thead>
                           <tr>
                               <th>الرقم</th>
                               <th>اسم المنتج</th>
                               <th>السعر</th>
                               <th>القسم</th>
                               <th>الصورة</th>
                               <th>الإجراءات</th>
                           </tr>
                       </thead>
                       <tbody>
                           <?php foreach ($products as $product): ?>
                           <?php 
                           $sectionName = 'غير محدد';
                           foreach ($sections as $section) {
                               if ($section['id'] == $product['section_id']) {
                                   $sectionName = $section['name'];
                                   break;
                               }
                           }
                           ?>
                           <tr>
                               <td><strong><?php echo $product['id']; ?></strong></td>
                               <td><?php echo $product['name']; ?></td>
                               <td><strong><?php echo $product['price']; ?> ريال</strong></td>
                               <td><span style="background: var(--light-brown); color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;"><?php echo $sectionName; ?></span></td>
                               <td>
                                   <?php if (!empty($product['image']) && file_exists($product['image'])): ?>
                                   <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                   <?php else: ?>
                                   <span style="color: #999;">لا توجد صورة</span>
                                   <?php endif; ?>
                               </td>
                               <td>
                                   <div class="table-actions">
                                       <button type="button" class="btn btn-secondary btn-sm" onclick="toggleEditForm('product-<?php echo $product['id']; ?>')">
                                           <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                               <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                               <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                           </svg>
                                           تعديل
                                       </button>
                                       <form method="post" style="display: inline;" onsubmit="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">
                                           <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                           <button type="submit" name="delete_product" class="btn btn-danger btn-sm">
                                               <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                   <polyline points="3,6 5,6 21,6"></polyline>
                                                   <path d="m19,6v14a2,2,0,0,1-2,2H7a2,2 0 0 1-2-2V6m3,0V4a2,2 0 0 1,2-2h4a2,2 0 0 1,2,2V6"></path>
                                               </svg>
                                               حذف
                                           </button>
                                       </form>
                                   </div>
                               </td>
                           </tr>
                           <tr id="edit-form-product-<?php echo $product['id']; ?>" style="display: none;">
                               <td colspan="6">
                                   <form method="post" enctype="multipart/form-data" class="edit-form">
                                       <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                       
                                       <div class="row" style="display: flex; flex-wrap: wrap; margin: 0 -10px;">
                                           <div class="col-md-6" style="flex: 0 0 50%; max-width: 50%; padding: 0 10px;">
                                               <div class="form-group">
                                                   <label>اسم المنتج</label>
                                                   <input type="text" name="product_name" class="form-control" value="<?php echo $product['name']; ?>" required>
                                               </div>
                                           </div>
                                           <div class="col-md-6" style="flex: 0 0 50%; max-width: 50%; padding: 0 10px;">
                                               <div class="form-group">
                                                   <label>السعر (ريال سعودي)</label>
                                                   <input type="number" name="product_price" class="form-control" value="<?php echo $product['price']; ?>" step="0.01" min="0" required>
                                               </div>
                                           </div>
                                       </div>
                                       
                                       <div class="row" style="display: flex; flex-wrap: wrap; margin: 0 -10px;">
                                           <div class="col-md-6" style="flex: 0 0 50%; max-width: 50%; padding: 0 10px;">
                                               <div class="form-group">
                                                   <label>القسم</label>
                                                   <select name="product_section" class="form-control">
                                                       <option value="">بدون قسم</option>
                                                       <?php foreach ($sections as $section): ?>
                                                       <option value="<?php echo $section['id']; ?>" <?php echo ($product['section_id'] == $section['id']) ? 'selected' : ''; ?>><?php echo $section['name']; ?></option>
                                                       <?php endforeach; ?>
                                                   </select>
                                               </div>
                                           </div>
                                           <div class="col-md-6" style="flex: 0 0 50%; max-width: 50%; padding: 0 10px;">
                                               <div class="form-group">
                                                   <label>صورة المنتج</label>
                                                   <div class="image-upload">
                                                       <?php if (!empty($product['image']) && file_exists($product['image'])): ?>
                                                       <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                                                       <?php else: ?>
                                                       <div class="upload-text">لا توجد صورة</div>
                                                       <?php endif; ?>
                                                       <input type="file" name="product_image" accept="image/*">
                                                       <div class="upload-text">انقر لتغيير الصورة</div>
                                                   </div>
                                               </div>
                                           </div>
                                       </div>
                                       
                                       <div class="form-actions">
                                           <button type="submit" name="update_product" class="btn btn-success">
                                               <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 5px;">
                                                   <polyline points="20,6 9,17 4,12"></polyline>
                                               </svg>
                                               حفظ التغييرات
                                           </button>
                                           <button type="button" class="btn btn-secondary" onclick="toggleEditForm('product-<?php echo $product['id']; ?>')">
                                               <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 5px;">
                                                   <line x1="18" y1="6" x2="6" y2="18"></line>
                                                   <line x1="6" y1="6" x2="18" y2="18"></line>
                                               </svg>
                                               إلغاء
                                           </button>
                                       </div>
                                   </form>
                               </td>
                           </tr>
                           <?php endforeach; ?>
                       </tbody>
                   </table>
               </div>
           </div>
           
           <!-- Social Media Tab -->
           <div class="tab-content <?php echo ($currentTab === 'social') ? 'active' : ''; ?>" id="social-tab">
               <h2 class="mb-20">إدارة وسائل التواصل الاجتماعي</h2>
               
               <form method="post">
                   <div class="form-group">
                       <label for="social-platform-input">المنصة</label>
                       <select id="social-platform-input" name="social_platform" class="form-control" required>
                           <option value="">اختر المنصة</option>
                           <option value="instagram">إنستقرام</option>
                           <option value="snapchat">سناب شات</option>
                           <option value="whatsapp">واتساب</option>
                           <option value="twitter">تويتر</option>
                           <option value="facebook">فيسبوك</option>
                           <option value="tiktok">تيك توك</option>
                       </select>
                   </div>
                   
                   <div class="form-group">
                       <label for="social-url-input">الرابط</label>
                       <input type="text" id="social-url-input" name="social_url" class="form-control" placeholder="أدخل رابط الحساب أو رقم الهاتف" required>
                   </div>
                   
                   <div class="form-actions">
                       <button type="submit" name="add_social" class="btn">
                           <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 8px;">
                               <line x1="12" y1="5" x2="12" y2="19"></line>
                               <line x1="5" y1="12" x2="19" y2="12"></line>
                           </svg>
                           إضافة منصة
                       </button>
                   </div>
               </form>
               
               <div class="table-container">
                   <table class="table">
                       <thead>
                           <tr>
                               <th>الرقم</th>
                               <th>المنصة</th>
                               <th>الرابط</th>
                               <th>الإجراءات</th>
                           </tr>
                       </thead>
                       <tbody>
                           <?php foreach ($socialMedia as $social): ?>
                           <tr>
                               <td><strong><?php echo $social['id']; ?></strong></td>
                               <td><span style="background: var(--light-brown); color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;"><?php echo getPlatformName($social['platform']); ?></span></td>
                               <td><?php echo $social['url']; ?></td>
                               <td>
                                   <div class="table-actions">
                                       <button type="button" class="btn btn-secondary btn-sm" onclick="toggleEditForm('social-<?php echo $social['id']; ?>')">
                                           <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                               <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                               <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                           </svg>
                                           تعديل
                                       </button>
                                       <form method="post" style="display: inline;" onsubmit="return confirm('هل أنت متأكد من حذف هذه المنصة؟')">
                                           <input type="hidden" name="social_id" value="<?php echo $social['id']; ?>">
                                           <button type="submit" name="delete_social" class="btn btn-danger btn-sm">
                                               <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                   <polyline points="3,6 5,6 21,6"></polyline>
                                                   <path d="m19,6v14a2,2,0,0,1-2,2H7a2,2 0 0 1-2-2V6m3,0V4a2,2 0 0 1,2-2h4a2,2 0 0 1,2,2V6"></path>
                                               </svg>
                                               حذف
                                           </button>
                                       </form>
                                   </div>
                               </td>
                           </tr>
                           <tr id="edit-form-social-<?php echo $social['id']; ?>" style="display: none;">
                               <td colspan="4">
                                   <form method="post" class="edit-form">
                                       <input type="hidden" name="social_id" value="<?php echo $social['id']; ?>">
                                       
                                       <div class="row" style="display: flex; flex-wrap: wrap; margin: 0 -10px;">
                                           <div class="col-md-6" style="flex: 0 0 50%; max-width: 50%; padding: 0 10px;">
                                               <div class="form-group">
                                                   <label>المنصة</label>
                                                   <select name="social_platform" class="form-control" required>
                                                       <option value="">اختر المنصة</option>
                                                       <option value="instagram" <?php echo ($social['platform'] == 'instagram') ? 'selected' : ''; ?>>إنستقرام</option>
                                                       <option value="snapchat" <?php echo ($social['platform'] == 'snapchat') ? 'selected' : ''; ?>>سناب شات</option>
                                                       <option value="whatsapp" <?php echo ($social['platform'] == 'whatsapp') ? 'selected' : ''; ?>>واتساب</option>
                                                       <option value="twitter" <?php echo ($social['platform'] == 'twitter') ? 'selected' : ''; ?>>تويتر</option>
                                                       <option value="facebook" <?php echo ($social['platform'] == 'facebook') ? 'selected' : ''; ?>>فيسبوك</option>
                                                       <option value="tiktok" <?php echo ($social['platform'] == 'tiktok') ? 'selected' : ''; ?>>تيك توك</option>
                                                   </select>
                                               </div>
                                           </div>
                                           <div class="col-md-6" style="flex: 0 0 50%; max-width: 50%; padding: 0 10px;">
                                               <div class="form-group">
                                                   <label>الرابط</label>
                                                   <input type="text" name="social_url" class="form-control" value="<?php echo $social['url']; ?>" placeholder="أدخل رابط الحساب أو رقم الهاتف" required>
                                               </div>
                                           </div>
                                       </div>
                                       
                                       <div class="form-actions">
                                           <button type="submit" name="update_social" class="btn btn-success">
                                               <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 5px;">
                                                   <polyline points="20,6 9,17 4,12"></polyline>
                                               </svg>
                                               حفظ التغييرات
                                           </button>
                                           <button type="button" class="btn btn-secondary" onclick="toggleEditForm('social-<?php echo $social['id']; ?>')">
                                               <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 5px;">
                                                   <line x1="18" y1="6" x2="6" y2="18"></line>
                                                   <line x1="6" y1="6" x2="18" y2="18"></line>
                                               </svg>
                                               إلغاء
                                           </button>
                                       </div>
                                   </form>
                               </td>
                           </tr>
                           <?php endforeach; ?>
                       </tbody>
                   </table>
               </div>
           </div>
           
           <!-- Colors Tab -->
           <div class="tab-content <?php echo ($currentTab === 'colors') ? 'active' : ''; ?>" id="colors-tab">
               <h2 class="mb-20">إدارة ألوان الموقع</h2>
               
               <form method="post">
                   <div class="form-group">
                       <label>اللون الأساسي (البني الداكن)</label>
                       <div class="color-input-group">
                           <input type="color" id="primary-brown-input" name="primary_brown" class="color-input" value="<?php echo $primaryBrown ?: '#4A0E0E'; ?>">
                           <div class="color-label"><?php echo $primaryBrown ?: '#4A0E0E'; ?></div>
                       </div>
                   </div>
                   
                   <div class="form-group">
                       <label>اللون الثانوي (البني الفاتح)</label>
                       <div class="color-input-group">
                           <input type="color" id="light-brown-input" name="light_brown" class="color-input" value="<?php echo $lightBrown ?: '#7A2C2C'; ?>">
                           <div class="color-label"><?php echo $lightBrown ?: '#7A2C2C'; ?></div>
                       </div>
                   </div>
                   
                   <div class="form-group">
                       <label>لون التمييز (الذهبي)</label>
                       <div class="color-input-group">
                           <input type="color" id="accent-gold-input" name="accent_gold" class="color-input" value="<?php echo $accentGold ?: '#D4A574'; ?>">
                           <div class="color-label"><?php echo $accentGold ?: '#D4A574'; ?></div>
                       </div>
                   </div>
                   
                   <div class="form-group">
                       <label>لون الخلفية الفاتح</label>
                       <div class="color-input-group">
                           <input type="color" id="light-bg-input" name="light_bg" class="color-input" value="<?php echo $lightBg ?: '#F8F6F3'; ?>">
                           <div class="color-label"><?php echo $lightBg ?: '#F8F6F3'; ?></div>
                       </div>
                   </div>
                   
                   <div class="form-group">
                       <label>لون النص الرئيسي</label>
                       <div class="color-input-group">
                           <input type="color" id="text-dark-input" name="text_dark" class="color-input" value="<?php echo $textDark ?: '#333333'; ?>">
                           <div class="color-label"><?php echo $textDark ?: '#333333'; ?></div>
                       </div>
                   </div>
                   
                   <div class="form-actions">
                       <button type="submit" name="update_colors" class="btn btn-success">
                           <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 8px;">
                               <polyline points="20,6 9,17 4,12"></polyline>
                           </svg>
                           تحديث الألوان
                       </button>
                       <button type="submit" name="reset_colors" class="btn btn-secondary">
                           <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 8px;">
                               <polyline points="1,4 10,15 23,4"></polyline>
                           </svg>
                           استعادة الافتراضي
                       </button>
                   </div>
               </form>
           </div>
           
           <!-- Logo Tab -->
           <div class="tab-content <?php echo ($currentTab === 'logo') ? 'active' : ''; ?>" id="logo-tab">
               <h2 class="mb-20">إدارة الشعار</h2>
               
               <form method="post" enctype="multipart/form-data">
                   <div class="form-group text-center">
                       <label>الشعار الحالي</label>
                       <div class="image-upload">
                           <?php if (!empty($logoImage) && file_exists($logoImage)): ?>
                           <img src="<?php echo $logoImage; ?>" alt="Logo">
                           <?php else: ?>
                           <div class="upload-text">لا يوجد شعار</div>
                           <?php endif; ?>
                           <input type="file" id="logo-image-input" name="logo_image" accept="image/*">
                           <div class="upload-text">انقر لتغيير الشعار</div>
                       </div>
                   </div>
                   
                   <div class="text-center">
                       <button type="submit" name="update_logo" class="btn btn-success">
                           <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 8px;">
                               <polyline points="20,6 9,17 4,12"></polyline>
                           </svg>
                           تحديث الشعار
                       </button>
                   </div>
               </form>
           </div>
           
           <!-- Settings Tab -->
           <div class="tab-content <?php echo ($currentTab === 'settings') ? 'active' : ''; ?>" id="settings-tab">
               <h2 class="mb-20">إعدادات الحساب</h2>
               
               <form method="post">
                   <div class="form-group">
                       <label for="admin-email">البريد الإلكتروني</label>
                       <input type="email" id="admin-email" name="admin_email" class="form-control" value="<?php echo $admin['email']; ?>" required>
                   </div>
                   
                   <button type="submit" name="change_email" class="btn btn-success mb-20">
                       <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 8px;">
                           <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                           <polyline points="22,6 12,13 2,6"></polyline>
                       </svg>
                       تحديث البريد الإلكتروني
                   </button>
               </form>
               
               <hr style="border: none; border-top: 1px solid #eee; margin: 30px 0;">
               
               <form method="post">
                   <div class="form-group">
                       <label for="current-password">كلمة المرور الحالية</label>
                       <input type="password" id="current-password" name="current_password" class="form-control" placeholder="أدخل كلمة المرور الحالية" required>
                   </div>
                   
                   <div class="form-group">
                       <label for="new-password">كلمة المرور الجديدة</label>
                       <input type="password" id="new-password" name="new_password" class="form-control" placeholder="أدخل كلمة المرور الجديدة" required>
                   </div>
                   
                   <div class="form-group">
                       <label for="confirm-password">تأكيد كلمة المرور</label>
                       <input type="password" id="confirm-password" name="confirm_password" class="form-control" placeholder="أعد إدخال كلمة المرور الجديدة" required>
                   </div>
                   
                   <button type="submit" name="change_password" class="btn btn-success">
                       <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 8px;">
                           <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                           <circle cx="12" cy="16" r="1"></circle>
                           <path d="m7 11 V7a5 5 0 0 1 10 0v4"></path>
                       </svg>
                       تغيير كلمة المرور
                   </button>
               </form>
           </div>
       </div>
   </div>
   
   <script>
       // Toggle edit form for any entity
       function toggleEditForm(formId) {
           const editForm = document.getElementById('edit-form-' + formId);
           if (editForm.style.display === 'none' || editForm.style.display === '') {
               editForm.style.display = 'table-row';
           } else {
               editForm.style.display = 'none';
           }
       }
       
       // Update color labels when color inputs change
       document.addEventListener('DOMContentLoaded', function() {
           const colorInputs = document.querySelectorAll('.color-input');
           colorInputs.forEach(input => {
               input.addEventListener('input', function() {
                   const label = this.nextElementSibling;
                   label.textContent = this.value;
               });
           });
       });
   </script>
</body>
</html>