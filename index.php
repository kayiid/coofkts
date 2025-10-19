<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

// Get settings
$logoImage = getSetting('logo');
$primaryBrown = getSetting('primary_brown');
$lightBrown = getSetting('light_brown');
$accentGold = getSetting('accent_gold');
$lightBg = getSetting('light_bg');
$textDark = getSetting('text_dark');

// Get sections and products
$sections = getSections();
$products = getProducts(isset($_GET['section']) ? $_GET['section'] : null);
$socialMedia = getSocialMedia();

// Current section
$currentSection = isset($_GET['section']) ? $_GET['section'] : null;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>موقع مقهى القهوة المميزة</title>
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
       }
       
       .container {
           max-width: 450px;
           margin: 0 auto;
           padding: 0 20px;
       }
       
       /* Header Styles */
       .header {
           background: linear-gradient(135deg, var(--primary-brown) 0%, var(--light-brown) 100%);
           padding: 25px 0;
           text-align: center;
           border-radius: 0 0 25px 25px;
           box-shadow: var(--shadow);
           margin-bottom: 30px;
           position: relative;
       }
       
       .hamburger-menu {
           position: absolute;
           top: 20px;
           right: 20px;
           background: rgba(255,255,255,0.2);
           border: none;
           color: var(--white);
           padding: 12px;
           border-radius: 12px;
           cursor: pointer;
           transition: var(--transition);
           backdrop-filter: blur(10px);
       }
       
       .hamburger-menu:hover {
           background: rgba(255,255,255,0.3);
           transform: scale(1.05);
       }
       
       .menu-overlay {
           position: fixed;
           top: 0;
           right: -100%;
           width: 100%;
           height: 100vh;
           background: rgba(0,0,0,0.8);
           z-index: 1000;
           transition: var(--transition);
           backdrop-filter: blur(5px);
       }
       
       .menu-overlay.active {
           right: 0;
       }
       
       .menu-content {
           background: linear-gradient(135deg, var(--white) 0%, #F8F6F3 100%);
           width: 320px;
           height: 100%;
           padding: 30px;
           box-shadow: -10px 0 30px rgba(0,0,0,0.3);
           transform: translateX(100%);
           transition: var(--transition);
       }
       
       .menu-overlay.active .menu-content {
           transform: translateX(0);
       }
       
       .menu-header {
           display: flex;
           justify-content: space-between;
           align-items: center;
           margin-bottom: 30px;
           padding-bottom: 20px;
           border-bottom: 2px solid var(--accent-gold);
       }
       
       .menu-title {
           font-size: 24px;
           font-weight: 700;
           color: var(--primary-brown);
       }
       
       .close-menu {
           background: var(--light-brown);
           border: none;
           color: var(--white);
           padding: 10px;
           border-radius: 8px;
           cursor: pointer;
           transition: var(--transition);
       }
       
       .close-menu:hover {
           background: var(--primary-brown);
           transform: rotate(90deg);
       }
       
       .menu-item {
           padding: 15px 20px;
           margin-bottom: 10px;
           background: var(--white);
           border-radius: 12px;
           cursor: pointer;
           transition: var(--transition);
           box-shadow: var(--shadow-light);
           border-right: 4px solid transparent;
       }
       
       .menu-item:hover {
           background: var(--light-bg);
           border-right-color: var(--accent-gold);
           transform: translateX(-5px);
       }
       
       .menu-item.active {
           background: var(--primary-brown);
           color: var(--white);
           border-right-color: var(--accent-gold);
       }
       
       .logo-container {
           width: 140px;
           height: 140px;
           background: var(--white);
           border-radius: 25px;
           margin: 0 auto 20px;
           display: flex;
           align-items: center;
           justify-content: center;
           box-shadow: 0 15px 35px rgba(0,0,0,0.2);
           border: 3px solid var(--accent-gold);
       }
       
       .logo {
           max-width: 90%;
           max-height: 90%;
           border-radius: 15px;
           object-fit: cover;
       }
       
       .tagline {
           color: var(--white);
           font-size: 20px;
           font-weight: 500;
           margin-top: 15px;
           text-shadow: 0 2px 4px rgba(0,0,0,0.3);
       }
       
       /* شريط الأقسام المتحرك */
       .sections-scroll-container {
           background: var(--white);
           padding: 15px 0;
           margin: 0 20px 20px;
           border-radius: var(--radius);
           box-shadow: var(--shadow-light);
           overflow-x: auto;
           white-space: nowrap;
           -webkit-overflow-scrolling: touch;
           scrollbar-width: thin;
           scrollbar-color: var(--accent-gold) var(--light-bg);
       }
       
       .sections-scroll-container::-webkit-scrollbar {
           height: 8px;
       }
       
       .sections-scroll-container::-webkit-scrollbar-track {
           background: var(--light-bg);
           border-radius: 10px;
       }
       
       .sections-scroll-container::-webkit-scrollbar-thumb {
           background-color: var(--accent-gold);
           border-radius: 10px;
       }
       
       .section-scroll-item {
           display: inline-block;
           padding: 10px 20px;
           margin: 0 8px;
           background: var(--light-bg);
           border-radius: 25px;
           font-weight: 600;
           color: var(--text-dark);
           cursor: pointer;
           transition: var(--transition);
           border: 2px solid transparent;
       }
       
       .section-scroll-item:hover {
           background: rgba(212, 165, 116, 0.1);
           border-color: var(--accent-gold);
       }
       
       .section-scroll-item.active {
           background: linear-gradient(135deg, var(--primary-brown) 0%, var(--light-brown) 100%);
           color: var(--white);
           border-color: var(--accent-gold);
       }
       
       /* Products Grid */
       .products-grid {
           display: grid;
           grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
           gap: 25px;
           margin-bottom: 40px;
       }
       
       .product-card {
           background: var(--white);
           border-radius: var(--radius);
           overflow: hidden;
           box-shadow: var(--shadow-light);
           transition: var(--transition);
           border: 1px solid rgba(212, 165, 116, 0.2);
       }
       
       .product-card:hover {
           transform: translateY(-8px);
           box-shadow: var(--shadow);
       }
       
       .product-image-container {
           position: relative;
           height: 200px;
           overflow: hidden;
           cursor: pointer;
       }
       
       .product-image {
           width: 100%;
           height: 100%;
           object-fit: cover;
           transition: var(--transition);
       }
       
       .product-image:hover {
           transform: scale(1.1);
       }
       
       .zoom-icon {
           position: absolute;
           top: 10px;
           left: 10px;
           background: rgba(0,0,0,0.7);
           color: var(--white);
           padding: 8px;
           border-radius: 50%;
           opacity: 0;
           transition: var(--transition);
       }
       
       .product-image-container:hover .zoom-icon {
           opacity: 1;
       }
       
       .product-info {
           background: linear-gradient(135deg, var(--primary-brown) 0%, var(--light-brown) 100%);
           color: var(--white);
           padding: 18px 20px;
           display: flex;
           justify-content: space-between;
           align-items: center;
       }
       
       .product-name {
           font-weight: 600;
           font-size: 18px;
       }
       
       .product-price {
           font-weight: 700;
           font-size: 20px;
           color: var(--accent-gold);
       }
       
       /* Image Modal */
       .image-modal {
           position: fixed;
           top: 0;
           left: 0;
           width: 100%;
           height: 100%;
           background: rgba(0,0,0,0.9);
           z-index: 2000;
           display: none;
           align-items: center;
           justify-content: center;
           backdrop-filter: blur(5px);
       }
       
       .image-modal.active {
           display: flex;
       }
       
       .modal-content {
           position: relative;
           max-width: 90%;
           max-height: 90%;
           animation: modalZoom 0.3s ease;
       }
       
       .modal-image {
           width: 100%;
           height: 100%;
           object-fit: contain;
           border-radius: var(--radius);
           box-shadow: 0 20px 60px rgba(0,0,0,0.5);
       }
       
       .close-modal {
           position: absolute;
           top: -15px;
           left: -15px;
           background: var(--primary-brown);
           color: var(--white);
           border: none;
           width: 40px;
           height: 40px;
           border-radius: 50%;
           cursor: pointer;
           display: flex;
           align-items: center;
           justify-content: center;
           box-shadow: var(--shadow);
           transition: var(--transition);
       }
       
       .close-modal:hover {
           background: var(--light-brown);
           transform: rotate(90deg);
       }
       
       @keyframes modalZoom {
           from {
               opacity: 0;
               transform: scale(0.5);
           }
           to {
               opacity: 1;
               transform: scale(1);
           }
       }
       
       /* Footer */
       .footer {
           text-align: center;
           padding: 30px 20px;
           background: var(--white);
           margin: 40px 20px 20px;
           border-radius: var(--radius);
           box-shadow: var(--shadow-light);
       }
       
       .developer-link {
           color: var(--primary-brown);
           text-decoration: none;
           font-weight: 600;
           transition: var(--transition);
           display: inline-block;
           margin-top: 10px;
       }
       
       .developer-link:hover {
           color: var(--light-brown);
           transform: translateY(-2px);
       }
       
       /* Social Media Section */
       .social-section {
           background: var(--white);
           padding: 25px 20px;
           margin: 0 20px 20px;
           border-radius: var(--radius);
           box-shadow: var(--shadow-light);
           text-align: center;
       }
       
       .social-title {
           font-size: 22px;
           font-weight: 700;
           color: var(--primary-brown);
           margin-bottom: 20px;
       }
       
       .social-links {
           display: flex;
           justify-content: center;
           gap: 20px;
           margin-top: 15px;
       }
       
       .social-link {
           display: inline-flex;
           align-items: center;
           justify-content: center;
           width: 50px;
           height: 50px;
           border-radius: 50%;
           background: linear-gradient(135deg, var(--primary-brown) 0%, var(--light-brown) 100%);
           color: var(--white);
           text-decoration: none;
           transition: var(--transition);
           box-shadow: var(--shadow-light);
       }
       
       .social-link:hover {
           transform: translateY(-5px);
           box-shadow: var(--shadow);
       }
       
       .social-link.instagram {
           background: linear-gradient(135deg, #833AB4 0%, #E1306C 50%, #F77737 100%);
       }
       
       .social-link.snapchat {
           background: linear-gradient(135deg, #FFFC00 0%, #FFFC00 100%);
           color: var(--text-dark);
       }
       
       .social-link.whatsapp {
           background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
       }
       
       .social-link.twitter {
           background: linear-gradient(135deg, #1DA1F2 0%, #0D8BD9 100%);
       }
       
       .social-link.facebook {
           background: linear-gradient(135deg, #4267B2 0%, #365899 100%);
       }
       
       .social-link.tiktok {
           background: linear-gradient(135deg, #000000 0%, #25F4EE 100%);
       }
       
       /* Admin Link */
       .admin-link {
           margin-top: 15px;
       }
       
       .admin-link a {
           display: inline-block;
           background: var(--primary-brown);
           color: var(--white);
           text-decoration: none;
           padding: 8px 15px;
           border-radius: 20px;
           font-size: 14px;
           font-weight: 500;
           transition: var(--transition);
       }
       
       .admin-link a:hover {
           background: var(--light-brown);
           transform: translateY(-2px);
       }
       
       /* Responsive */
       @media (max-width: 768px) {
           .container {
               padding: 0 15px;
           }
           
           .products-grid {
               grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
               gap: 20px;
           }
           
           .menu-content {
               width: 280px;
           }
           
           .sections-scroll-container {
               margin: 0 15px 20px;
           }
           
           .section-scroll-item {
               padding: 8px 15px;
               margin: 0 5px;
               font-size: 14px;
           }
       }
       
       @media (max-width: 480px) {
           .products-grid {
               grid-template-columns: 1fr;
           }
           
           .sections-scroll-container {
               margin: 0 10px 15px;
           }
           
           .section-scroll-item {
               padding: 6px 12px;
               margin: 0 3px;
               font-size: 13px;
           }
       }
   </style>
</head>
<body>
   <!-- Image Modal -->
   <div id="image-modal" class="image-modal">
       <div class="modal-content">
           <button class="close-modal" id="close-modal">
               <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                   <line x1="18" y1="6" x2="6" y2="18"></line>
                   <line x1="6" y1="6" x2="18" y2="18"></line>
               </svg>
           </button>
           <img id="modal-image" class="modal-image" src="" alt="">
       </div>
   </div>
 
   <!-- Menu Overlay -->
   <div id="menu-overlay" class="menu-overlay">
       <div class="menu-content">
           <div class="menu-header">
               <h3 class="menu-title">القائمة</h3>
               <button class="close-menu" id="close-menu">
                   <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                       <line x1="18" y1="6" x2="6" y2="18"></line>
                       <line x1="6" y1="6" x2="18" y2="18"></line>
                   </svg>
               </button>
           </div>
           
           <div id="menu-sections">
               <?php foreach ($sections as $section): ?>
               <div class="menu-item <?php echo ($currentSection == $section['id']) ? 'active' : ''; ?>" onclick="window.location.href='?section=<?php echo $section['id']; ?>'">
                   <strong><?php echo $section['name']; ?></strong>
               </div>
               <?php endforeach; ?>
           </div>
       </div>
   </div>
 
   <!-- Main Site -->
   <div id="main-site">
       <div class="header">
           <button class="hamburger-menu" id="hamburger-btn">
               <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                   <line x1="3" y1="6" x2="21" y2="6"></line>
                   <line x1="3" y1="12" x2="21" y2="12"></line>
                   <line x1="3" y1="18" x2="21" y2="18"></line>
               </svg>
           </button>
           
           <div class="logo-container">
               <img src="<?php echo $logoImage; ?>" alt="Logo" class="logo" id="main-logo">
           </div>
           <div class="tagline">قهوتنا تقنع الرأس</div>
       </div>
       
       <!-- شريط الأقسام المتحرك -->
       <div class="sections-scroll-container" id="sections-scroll">
           <div class="section-scroll-item <?php echo ($currentSection === null) ? 'active' : ''; ?>" onclick="window.location.href='index.php'">
               جميع المنتجات
           </div>
           <?php foreach ($sections as $section): ?>
           <div class="section-scroll-item <?php echo ($currentSection == $section['id']) ? 'active' : ''; ?>" onclick="window.location.href='?section=<?php echo $section['id']; ?>'">
               <?php echo $section['name']; ?>
           </div>
           <?php endforeach; ?>
       </div>
       
       <div class="container">
           <div class="products-grid" id="products-container">
               <?php if (count($products) > 0): ?>
               <?php foreach ($products as $product): ?>
               <div class="product-card">
                   <div class="product-image-container" onclick="openImageModal('<?php echo $product['image']; ?>', '<?php echo $product['name']; ?>')">
                       <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="product-image">
                       <div class="zoom-icon">
                           <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                               <circle cx="11" cy="11" r="8"></circle>
                               <path d="m21 21-4.35-4.35"></path>
                               <line x1="11" y1="8" x2="11" y2="14"></line>
                               <line x1="8" y1="11" x2="14" y2="11"></line>
                           </svg>
                       </div>
                   </div>
                   <div class="product-info">
                       <span class="product-name"><?php echo $product['name']; ?></span>
                       <span class="product-price"><?php echo $product['price']; ?> ريال</span>
                   </div>
               </div>
               <?php endforeach; ?>
               <?php else: ?>
               <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #666;">
                   <p style="font-size: 18px;">لا توجد منتجات لعرضها</p>
               </div>
               <?php endif; ?>
           </div>
           
           <!-- Social Media Section -->
           <div class="social-section">
               <h3 class="social-title">تواصل معنا</h3>
               <p>تابعنا على وسائل التواصل الاجتماعي</p>
               <div class="social-links" id="social-links-container">
                   <?php foreach ($socialMedia as $social): ?>
                   <a href="<?php echo $social['url']; ?>" class="social-link <?php echo $social['platform']; ?>" target="_blank">
                       <?php if ($social['platform'] == 'instagram'): ?>
                       <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                           <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.059-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zM5.838 12a6.162 6.162 0 1 1 12.324 0 6.162 6.162 0 0 1-12.324 0zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm4.965-10.405a1.44 1.44 0 1 1 2.881.001 1.44 1.44 0 0 1-2.881-.001z"/>
                       </svg>
                       <?php elseif ($social['platform'] == 'snapchat'): ?>
                       <div style="width: 24px; height: 24px; border-radius: 50%; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #FFFC00;">
                           <img src="https://z-cdn-media.chatglm.cn/files/28afa94e-d256-4fd3-a9f6-6d3fb7f1c95a_Untitled%20design.png?auth_key=1788086136-4cae826b8fc1455f87b741ccae392004-0-4db99a40432ee14d247f60ab4a5c6e6c" alt="Snapchat" style="width: 20px; height: 20px; object-fit: contain;">
                       </div>
                       <?php elseif ($social['platform'] == 'whatsapp'): ?>
                       <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                           <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                       </svg>
                       <?php elseif ($social['platform'] == 'twitter'): ?>
                       <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                           <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                       </svg>
                       <?php elseif ($social['platform'] == 'facebook'): ?>
                       <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                           <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                       </svg>
                       <?php elseif ($social['platform'] == 'tiktok'): ?>
                       <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                           <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                       </svg>
                       <?php endif; ?>
                   </a>
                   <?php endforeach; ?>
               </div>
           </div>
           
           <div class="footer">
               <p><strong>مقهى القهوة المميزة</strong></p>
               <p>جميع الحقوق محفوظة © <?php echo date('Y'); ?></p>
               <p>برمجة و تطوير: <a href="https://wa.me/966501594696" class="developer-link" target="_blank">كايد</a></p>
               
               <div class="admin-link">
                   <a href="admin.php">لوحة التحكم</a>
               </div>
           </div>
       </div>
   </div>
   
   <script>
       // Event Listeners Setup
       document.addEventListener('DOMContentLoaded', function() {
           // Menu toggle
           document.getElementById('hamburger-btn').addEventListener('click', () => {
               setMenuOpen(true);
           });
           
           document.getElementById('close-menu').addEventListener('click', () => {
               setMenuOpen(false);
           });
           
           // Close menu when clicking overlay
           document.getElementById('menu-overlay').addEventListener('click', (e) => {
               if (e.target.id === 'menu-overlay') {
                   setMenuOpen(false);
               }
           });
           
           // Image modal
           document.getElementById('close-modal').addEventListener('click', closeImageModal);
           document.getElementById('image-modal').addEventListener('click', (e) => {
               if (e.target.id === 'image-modal') {
                   closeImageModal();
               }
           });
           
           // Keyboard shortcuts
           document.addEventListener('keydown', (e) => {
               if (e.key === 'Escape') {
                   if (document.getElementById('image-modal').classList.contains('active')) {
                       closeImageModal();
                   } else if (document.getElementById('menu-overlay').classList.contains('active')) {
                       setMenuOpen(false);
                   }
               }
           });
       });
       
       // UI Management
       function setMenuOpen(isOpen) {
           const menuOverlay = document.getElementById('menu-overlay');
           menuOverlay.classList.toggle('active', isOpen);
           
           // Prevent body scroll when menu is open
           document.body.style.overflow = isOpen ? 'hidden' : 'auto';
       }
       
       // Image Modal Functions
       function openImageModal(imageSrc, productName) {
           const modalImage = document.getElementById('modal-image');
           const imageModal = document.getElementById('image-modal');
           
           modalImage.src = imageSrc;
           modalImage.alt = productName;
           imageModal.classList.add('active');
           document.body.style.overflow = 'hidden';
       }
       
       function closeImageModal() {
           const imageModal = document.getElementById('image-modal');
           imageModal.classList.remove('active');
           document.body.style.overflow = 'auto';
       }
   </script>
</body>
</html>