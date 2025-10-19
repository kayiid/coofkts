<?php
require_once 'config.php';

// Function to create admin users table if not exists
function createAdminUsersTable() {
    global $conn;
    
    $sql = "CREATE TABLE IF NOT EXISTS admin_users (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    return $conn->query($sql);
}

// Function to create other necessary tables
function createTables() {
    global $conn;
    
    // Create admin_users table
    createAdminUsersTable();
    
    // Create sections table
    $conn->query("CREATE TABLE IF NOT EXISTS sections (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL
    )");
    
    // Create products table
    $conn->query("CREATE TABLE IF NOT EXISTS products (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        section_id INT(11),
        image VARCHAR(255) NOT NULL,
        FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE SET NULL
    )");
    
    // Create social_media table
    $conn->query("CREATE TABLE IF NOT EXISTS social_media (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        platform VARCHAR(50) NOT NULL,
        url VARCHAR(255) NOT NULL
    )");
    
    // Create settings table
    $conn->query("CREATE TABLE IF NOT EXISTS settings (
        setting_key VARCHAR(100) NOT NULL PRIMARY KEY,
        setting_value TEXT
    )");
}

// Function to get settings from database
function getSetting($key) {
    global $conn;
    $stmt = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['setting_value'];
    }
    return null;
}

// Function to update setting
function updateSetting($key, $value) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
    $stmt->bind_param("sss", $key, $value, $value);
    return $stmt->execute();
}

// Function to get all sections
function getSections() {
    global $conn;
    $result = $conn->query("SELECT * FROM sections ORDER BY id");
    $sections = [];
    while ($row = $result->fetch_assoc()) {
        $sections[] = $row;
    }
    return $sections;
}

// Function to get section by ID
function getSectionById($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM sections WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// Function to add section
function addSection($name) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO sections (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    return $stmt->execute();
}

// Function to update section
function updateSection($id, $name) {
    global $conn;
    $stmt = $conn->prepare("UPDATE sections SET name = ? WHERE id = ?");
    $stmt->bind_param("si", $name, $id);
    return $stmt->execute();
}

// Function to delete section
function deleteSection($id) {
    global $conn;
    // First, update products to set section_id to NULL
    $stmt = $conn->prepare("UPDATE products SET section_id = NULL WHERE section_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    // Then delete the section
    $stmt = $conn->prepare("DELETE FROM sections WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

// Function to get all products
function getProducts($sectionId = null) {
    global $conn;
    if ($sectionId) {
        $stmt = $conn->prepare("SELECT p.*, s.name as section_name FROM products p LEFT JOIN sections s ON p.section_id = s.id WHERE p.section_id = ? ORDER BY p.id");
        $stmt->bind_param("i", $sectionId);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = $conn->query("SELECT p.*, s.name as section_name FROM products p LEFT JOIN sections s ON p.section_id = s.id ORDER BY p.id");
    }
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    return $products;
}

// Function to get product by ID
function getProductById($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// Function to add product
function addProduct($name, $price, $sectionId, $image) {
    global $conn;
    
    // تعديل الاستعلام للسماح بقيم NULL لـ section_id
    if ($sectionId === null) {
        $stmt = $conn->prepare("INSERT INTO products (name, price, section_id, image) VALUES (?, ?, NULL, ?)");
        $stmt->bind_param("sds", $name, $price, $image);
    } else {
        $stmt = $conn->prepare("INSERT INTO products (name, price, section_id, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdis", $name, $price, $sectionId, $image);
    }
    
    return $stmt->execute();
}

// Function to update product
function updateProduct($id, $name, $price, $sectionId, $image) {
    global $conn;
    
    // تعديل الاستعلام للسماح بقيم NULL لـ section_id
    if ($sectionId === null) {
        $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, section_id = NULL, image = ? WHERE id = ?");
        $stmt->bind_param("sdsi", $name, $price, $image, $id);
    } else {
        $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, section_id = ?, image = ? WHERE id = ?");
        $stmt->bind_param("sdisi", $name, $price, $sectionId, $image, $id);
    }
    
    return $stmt->execute();
}

// Function to delete product
function deleteProduct($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

// Function to get all social media links
function getSocialMedia() {
    global $conn;
    $result = $conn->query("SELECT * FROM social_media ORDER BY id");
    $socialMedia = [];
    while ($row = $result->fetch_assoc()) {
        $socialMedia[] = $row;
    }
    return $socialMedia;
}

// Function to get social media by ID
function getSocialMediaById($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM social_media WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// Function to add social media
function addSocialMedia($platform, $url) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO social_media (platform, url) VALUES (?, ?)");
    $stmt->bind_param("ss", $platform, $url);
    return $stmt->execute();
}

// Function to update social media
function updateSocialMedia($id, $platform, $url) {
    global $conn;
    $stmt = $conn->prepare("UPDATE social_media SET platform = ?, url = ? WHERE id = ?");
    $stmt->bind_param("ssi", $platform, $url, $id);
    return $stmt->execute();
}

// Function to delete social media
function deleteSocialMedia($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM social_media WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

// Function to get admin user by email
function getAdminByEmail($email) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM admin_users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}  

// Function to update admin email
function updateAdminEmail($id, $email) {
    global $conn;
    $stmt = $conn->prepare("UPDATE admin_users SET email = ? WHERE id = ?");
    $stmt->bind_param("si", $email, $id);
    return $stmt->execute();
}

// Function to update admin password
function updateAdminPassword($id, $password) {
    global $conn;
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $hashedPassword, $id);
    return $stmt->execute();
}

// Function to get platform name in Arabic
function getPlatformName($platform) {
    switch($platform) {
        case 'instagram': return 'إنستقرام';
        case 'snapchat': return 'سناب شات';
        case 'whatsapp': return 'واتساب';
        case 'twitter': return 'تويتر';
        case 'facebook': return 'فيسبوك';
        case 'tiktok': return 'تيك توك';
        default: return $platform;
    }
}

// Function to format URL based on platform
function formatUrl($platform, $url) {
    if ($platform === 'whatsapp' && !strpos($url, 'https://')) {
        return 'https://wa.me/' . preg_replace('/\D/', '', $url);
    } else if ($platform === 'instagram' && !strpos($url, 'https://')) {
        return 'https://instagram.com/' . $url;
    } else if ($platform === 'snapchat' && !strpos($url, 'https://')) {
        return 'https://snapchat.com/add/' . $url;
    } else if ($platform === 'twitter' && !strpos($url, 'https://')) {
        return 'https://twitter.com/' . $url;
    } else if ($platform === 'facebook' && !strpos($url, 'https://')) {
        return 'https://facebook.com/' . $url;
    } else if ($platform === 'tiktok' && !strpos($url, 'https://')) {
        return 'https://tiktok.com/@' . $url;
    }
    return $url;
}

// Function to check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

// Function to redirect
function redirect($url) {
    header("Location: $url");
    exit;
}

// Function to sanitize input
function sanitizeInput($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $conn->real_escape_string($data);
}
?>