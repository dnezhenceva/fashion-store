<?php
ini_set('display_errors', 0);

include 'config.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$allowed_pages = ['home', 'shop', 'about', 'contacts'];
if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}
$page_titles = [
    'home' => 'Fashion Store - Главная',
    'shop' => 'Fashion Store - Магазин',
    'about' => 'Fashion Store - О нас',
    'contacts' => 'Fashion Store - Контакты'
];
$page_title = isset($page_titles[$page]) ? $page_titles[$page] : 'Fashion Store';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
            background: #f8f9fa;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Шапка */
        .header {
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo a {
            text-decoration: none;
            color: #2c3e50;
            font-size: 24px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo a i {
            color: #e74c3c;
            font-size: 28px;
        }
        
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 30px;
        }
        
        .nav-menu a {
            text-decoration: none;
            color: #34495e;
            font-weight: bold;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: color 0.3s;
        }
        
        .nav-menu a:hover {
            color: #e74c3c;
        }
        
        .nav-menu a.active {
            color: #e74c3c;
        }
        
        .auth-section {
            display: flex;
            gap: 10px;
        }
        
        .auth-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .auth-btn:first-child {
            background: transparent;
            color: #34495e;
            border: 2px solid #ecf0f1;
        }
        
        .auth-btn:last-child {
            background: #e74c3c;
            color: white;
        }
        
        .auth-btn:hover {
            transform: translateY(-2px);
        }
        
        /* Футер */
        .footer {
            background: #2c3e50;
            color: white;
            padding: 60px 0 20px;
            margin-top: 60px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-section h3 {
            font-size: 20px;
            margin-bottom: 20px;
            color: white;
        }
        
        .footer-section p {
            color: #bdc3c7;
            margin-bottom: 15px;
        }
        
        .footer-section ul {
            list-style: none;
        }
        
        .footer-section ul li {
            margin-bottom: 10px;
        }
        
        .footer-section ul li a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-section ul li a:hover {
            color: #e74c3c;
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #34495e;
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            background: #e74c3c;
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #34495e;
            color: #95a5a6;
            font-size: 14px;
        }
        
        /* Модальные окна */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .modal-content {
            background: white;
            border-radius: 15px;
            width: 100%;
            max-width: 500px;
            animation: modalAppear 0.3s ease;
        }
        
        @keyframes modalAppear {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 30px;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .modal-header h2 {
            font-size: 24px;
            color: #2c3e50;
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            color: #95a5a6;
            cursor: pointer;
            transition: color 0.3s;
        }
        
        .modal-close:hover {
            color: #e74c3c;
        }
        
        .modal-body {
            padding: 30px;
        }
        
        /* Формы */
        .auth-form .form-group {
            margin-bottom: 20px;
        }
        
        .auth-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .auth-form input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .auth-form input:focus {
            outline: none;
            border-color: #3498db;
        }
        
        .submit-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .form-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ecf0f1;
            color: #7f8c8d;
        }
        
        .form-footer a {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
        }
        
        .form-footer a:hover {
            text-decoration: underline;
        }
        
        /* Адаптивность */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
    
    <!-- Стили для конкретной страницы -->
    <?php if($page == 'home'): ?>
    <style>
        /* Стили для главной страницы */
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
            text-align: center;
            margin-bottom: 60px;
        }
        
        .hero-title {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .hero-subtitle {
            font-size: 20px;
            margin-bottom: 40px;
            opacity: 0.9;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }
        
        .hero-btn {
            padding: 15px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }
        
        .hero-btn.primary {
            background: white;
            color: #667eea;
        }
        
        .hero-btn.secondary {
            background: transparent;
            color: white;
            border: 2px solid rgba(255,255,255,0.3);
        }
        
        .hero-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        /* Особенности */
        .features-section {
            padding: 80px 0;
            background: white;
        }
        
        .section-title {
            text-align: center;
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 50px;
            color: #2c3e50;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            text-align: center;
        }
        
        .feature-card {
            padding: 40px 30px;
            border-radius: 15px;
            background: #f8f9fa;
            transition: all 0.3s;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            background: white;
        }
        
        .feature-icon {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 20px;
        }
        
        .feature-card h3 {
            font-size: 20px;
            margin-bottom: 15px;
            color: #2c3e50;
        }
        
        .feature-card p {
            color: #7f8c8d;
            line-height: 1.6;
        }
        
        /* Категории */
        .categories-section {
            padding: 80px 0;
            background: #f8f9fa;
        }
        
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .category-card {
            text-decoration: none;
            color: inherit;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }
        
        .category-image {
            height: 200px;
            background-size: cover;
            background-position: center;
        }
        
        .category-card h3 {
            padding: 25px 20px 10px;
            font-size: 22px;
            color: #2c3e50;
        }
        
        .category-card p {
            padding: 0 20px 25px;
            color: #667eea;
            font-weight: bold;
            font-size: 20px;
        }
        
        /* Товары */
        .featured-products {
            padding: 80px 0;
            background: white;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }
        
        .view-all {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: gap 0.3s;
        }
        
        .view-all:hover {
            gap: 10px;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }
        
        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }
        
        .product-image {
            height: 250px;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .product-card:hover .product-image img {
            transform: scale(1.05);
        }
        
        .product-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: bold;
            color: white;
        }
        
        .in-stock {
            background: #27ae60;
        }
        
        .low-stock {
            background: #f39c12;
        }
        
        .product-info {
            padding: 25px;
        }
        
        .product-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #2c3e50;
        }
        
        .product-category {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .product-description {
            color: #5d6d7e;
            font-size: 14px;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        
        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .product-price {
            font-size: 24px;
            font-weight: bold;
            color: #e74c3c;
        }
        
        .add-to-cart-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .add-to-cart-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 32px;
            }
            
            .hero-subtitle {
                font-size: 18px;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .hero-btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
            
            .section-title {
                font-size: 28px;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }
        }
        
        @media (max-width: 480px) {
            .hero-title {
                font-size: 28px;
            }
            
            .hero-subtitle {
                font-size: 16px;
            }
            
            .section-title {
                font-size: 24px;
            }
            
            .features-grid,
            .categories-grid,
            .products-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <?php elseif($page == 'shop'): ?>
    <style>
        /* Стили для страницы магазина */
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
            margin-bottom: 40px;
        }
        
        .page-title {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .page-subtitle {
            font-size: 20px;
            opacity: 0.9;
        }
        
        /* Фильтры */
        .shop-controls {
            background: white;
            padding: 30px 0;
            margin-bottom: 40px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .shop-filters h3 {
            font-size: 20px;
            color: #2c3e50;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .filter-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .filter-btn {
            padding: 12px 25px;
            background: #f8f9fa;
            border: 2px solid #ecf0f1;
            border-radius: 25px;
            text-decoration: none;
            color: #5d6d7e;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s;
        }
        
        .filter-btn:hover,
        .filter-btn.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
            transform: translateY(-2px);
        }
        
        .view-options {
            text-align: center;
            color: #7f8c8d;
            font-weight: 600;
            font-size: 16px;
        }
        
        /* Сетка товаров магазина */
        .shop-products {
            padding: 40px 0;
        }
        
        .shop-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .shop-product {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        
        .shop-product:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }
        
        .product-image {
            height: 250px;
            position: relative;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .shop-product:hover .product-image img {
            transform: scale(1.05);
        }
        
        .product-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: bold;
            color: white;
        }
        
        .in-stock {
            background: #27ae60;
        }
        
        .low-stock {
            background: #f39c12;
        }
        
        .out-stock {
            background: #e74c3c;
        }
        
        .product-info {
            padding: 25px;
        }
        
        .product-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #2c3e50;
        }
        
        .product-category {
            color: #667eea;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .product-description {
            color: #5d6d7e;
            font-size: 14px;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .product-details {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .detail-row:last-child {
            margin-bottom: 0;
        }
        
        .detail-row span:first-child {
            color: #7f8c8d;
        }
        
        .stock-count {
            font-weight: bold;
            color: #27ae60;
        }
        
        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .product-price {
            font-size: 28px;
            font-weight: bold;
            color: #e74c3c;
        }
        
        .product-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .btn-add-to-cart {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s;
            min-width: 140px;
        }
        
        .btn-add-to-cart:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }
        
        .btn-details {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s;
            min-width: 140px;
        }
        
        .btn-details:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }
        
        .no-products {
            grid-column: 1 / -1;
            text-align: center;
            padding: 80px 20px;
            color: #7f8c8d;
        }
        
        .no-products i {
            font-size: 64px;
            margin-bottom: 20px;
            color: #bdc3c7;
        }
        
        .no-products h3 {
            margin-bottom: 15px;
            color: #2c3e50;
            font-size: 24px;
        }
        
        .no-products p {
            font-size: 16px;
            line-height: 1.6;
        }
        
        .no-products a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        
        .no-products a:hover {
            text-decoration: underline;
        }
        
        /* Модальное окно товара */
        #productModal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        #productModal .modal-content {
            background: white;
            border-radius: 15px;
            max-width: 800px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            padding: 30px;
        }
        
        @media (max-width: 768px) {
            .page-title {
                font-size: 36px;
            }
            
            .page-subtitle {
                font-size: 18px;
            }
            
            .filter-buttons {
                gap: 10px;
            }
            
            .filter-btn {
                padding: 10px 20px;
                font-size: 14px;
            }
            
            .shop-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
            
            .product-footer {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .product-actions {
                width: 100%;
                flex-direction: row;
            }
            
            .btn-add-to-cart,
            .btn-details {
                flex: 1;
                min-width: auto;
            }
        }
        
        @media (max-width: 480px) {
            .page-title {
                font-size: 28px;
            }
            
            .page-subtitle {
                font-size: 16px;
            }
            
            .shop-grid {
                grid-template-columns: 1fr;
            }
            
            .product-actions {
                flex-direction: column;
            }
        }
    </style>
    <?php elseif($page == 'about'): ?>
    <style>
        /* Стили для страницы "О нас" */
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
            margin-bottom: 60px;
        }
        
        .page-title {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .page-subtitle {
            font-size: 20px;
            opacity: 0.9;
        }
        
        .about-content {
            padding: 40px 0;
        }
        
        .about-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 50px;
            margin-bottom: 60px;
        }
        
        .about-text h2 {
            color: #2c3e50;
            font-size: 32px;
            margin: 30px 0 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #667eea;
        }
        
        .about-text h2:first-child {
            margin-top: 0;
        }
        
        .about-text p {
            color: #5d6d7e;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 20px;
        }
        
        .values-list {
            list-style: none;
            margin-top: 20px;
        }
        
        .values-list li {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            transition: all 0.3s;
        }
        
        .values-list li:hover {
            background: white;
            transform: translateX(10px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .values-list i {
            color: #27ae60;
            font-size: 20px;
            margin-top: 3px;
            flex-shrink: 0;
        }
        
        .values-list span strong {
            color: #2c3e50;
            font-size: 16px;
            display: block;
            margin-bottom: 5px;
        }
        
        .about-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .stat-number {
            font-size: 42px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .stat-text {
            color: #7f8c8d;
            font-weight: 600;
            font-size: 16px;
        }
        
        .team-section h2 {
            text-align: center;
            font-size: 32px;
            color: #2c3e50;
            margin: 60px 0 40px;
        }
        
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .team-member {
            text-align: center;
            padding: 40px 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        
        .team-member:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }
        
        .member-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: white;
            font-size: 40px;
        }
        
        .team-member h3 {
            color: #2c3e50;
            font-size: 20px;
            margin-bottom: 10px;
        }
        
        .team-member p {
            color: #7f8c8d;
            font-size: 16px;
        }
        
        @media (max-width: 992px) {
            .about-grid {
                grid-template-columns: 1fr;
            }
            
            .about-stats {
                order: -1;
            }
        }
        
        @media (max-width: 768px) {
            .page-title {
                font-size: 36px;
            }
            
            .page-subtitle {
                font-size: 18px;
            }
            
            .about-text h2 {
                font-size: 28px;
            }
            
            .stat-number {
                font-size: 36px;
            }
            
            .team-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }
        
        @media (max-width: 480px) {
            .page-title {
                font-size: 28px;
            }
            
            .page-subtitle {
                font-size: 16px;
            }
            
            .about-text h2 {
                font-size: 24px;
            }
            
            .about-stats {
                grid-template-columns: 1fr;
            }
            
            .team-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <?php elseif($page == 'contacts'): ?>
    <style>
        /* Стили для страницы "Контакты" */
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
            margin-bottom: 60px;
        }
        
        .page-title {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .page-subtitle {
            font-size: 20px;
            opacity: 0.9;
        }
        
        .contacts-content {
            padding: 40px 0;
        }
        
        .contacts-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-bottom: 60px;
        }
        
        .contact-info h2,
        .contact-form-section h2 {
            color: #2c3e50;
            font-size: 32px;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid #667eea;
        }
        
        .contact-items {
            margin-bottom: 40px;
        }
        
        .contact-item {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            align-items: flex-start;
        }
        
        .contact-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            flex-shrink: 0;
        }
        
        .contact-details h3 {
            color: #2c3e50;
            font-size: 20px;
            margin-bottom: 8px;
        }
        
        .contact-details p {
            color: #5d6d7e;
            margin-bottom: 5px;
            font-size: 16px;
        }
        
        .contact-details p:last-child {
            font-size: 14px;
            color: #7f8c8d;
        }
        
        .social-contact {
            margin-top: 50px;
            padding-top: 30px;
            border-top: 2px solid #ecf0f1;
        }
        
        .social-contact h3 {
            color: #2c3e50;
            font-size: 24px;
            margin-bottom: 20px;
        }
        
        .social-contact .social-links {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .social-contact .social-links a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 25px;
            border-radius: 10px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .social-contact .social-links a:hover {
            transform: translateX(10px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        .contact-form .form-group {
            margin-bottom: 25px;
        }
        
        .contact-form label {
            display: block;
            margin-bottom: 10px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 16px;
        }
        
        .contact-form input,
        .contact-form select,
        .contact-form textarea {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #ecf0f1;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
            background: #f8f9fa;
        }
        
        .contact-form input:focus,
        .contact-form select:focus,
        .contact-form textarea:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .contact-form .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.3s;
        }
        
        .contact-form .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.3);
        }
        
        .map-section {
            margin-top: 80px;
            padding-top: 50px;
            border-top: 2px solid #ecf0f1;
        }
        
        .map-section h2 {
            text-align: center;
            font-size: 32px;
            color: #2c3e50;
            margin-bottom: 40px;
        }
        
        .map-placeholder {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 60px 40px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        
        .map-placeholder i {
            font-size: 64px;
            color: #667eea;
            margin-bottom: 20px;
        }
        
        .map-placeholder h3 {
            color: #2c3e50;
            font-size: 24px;
            margin-bottom: 15px;
        }
        
        .map-placeholder p {
            color: #7f8c8d;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .map-placeholder .map-note {
            font-size: 14px;
            color: #95a5a6;
            margin-top: 20px;
        }
        
        @media (max-width: 992px) {
            .contacts-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .page-title {
                font-size: 36px;
            }
            
            .page-subtitle {
                font-size: 18px;
            }
            
            .contact-info h2,
            .contact-form-section h2 {
                font-size: 28px;
            }
            
            .contact-item {
                flex-direction: column;
                text-align: center;
            }
            
            .contact-icon {
                margin: 0 auto;
            }
            
            .social-contact .social-links a {
                justify-content: center;
            }
            
            .map-section h2 {
                font-size: 28px;
            }
        }
        
        @media (max-width: 480px) {
            .page-title {
                font-size: 28px;
            }
            
            .page-subtitle {
                font-size: 16px;
            }
            
            .contact-info h2,
            .contact-form-section h2 {
                font-size: 24px;
            }
            
            .social-contact .social-links a {
                padding: 12px 20px;
                font-size: 14px;
            }
            
            .contact-form input,
            .contact-form select,
            .contact-form textarea {
                padding: 12px 15px;
            }
        }
    </style>
    <?php endif; ?>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <main>
        <?php
        $page_file = $page . '.php';
        if (file_exists($page_file)) {
            include $page_file;
        } else {
            include 'home.php';
        }
        ?>
    </main>
    
    <?php include 'footer.php'; ?>
    
    <?php if(!isset($_SESSION['user_id'])): ?>
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Вход в аккаунт</h2>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <form id="loginForm" class="auth-form">
                    <div class="form-group">
                        <label for="loginUsername">
                            <i class="fas fa-user"></i> Имя пользователя
                        </label>
                        <input type="text" id="loginUsername" name="username" required 
                               placeholder="Введите имя пользователя">
                    </div>
                    <div class="form-group">
                        <label for="loginPassword">
                            <i class="fas fa-lock"></i> Пароль
                        </label>
                        <input type="password" id="loginPassword" name="password" required 
                               placeholder="Введите пароль">
                    </div>
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-sign-in-alt"></i> Войти
                    </button>
                </form>
                <div class="form-footer">
                    <p>Нет аккаунта? <a href="#" class="switch-to-register">Зарегистрироваться</a></p>
                </div>
            </div>
        </div>
    </div>

    <div id="registerModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Регистрация</h2>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <form id="registerForm" class="auth-form">
                    <div class="form-group">
                        <label for="regUsername">
                            <i class="fas fa-user"></i> Имя пользователя
                        </label>
                        <input type="text" id="regUsername" name="username" required 
                               placeholder="Придумайте имя пользователя">
                    </div>
                    <div class="form-group">
                        <label for="regEmail">
                            <i class="fas fa-envelope"></i> Email
                        </label>
                        <input type="email" id="regEmail" name="email" required 
                               placeholder="Введите ваш email">
                    </div>
                    <div class="form-group">
                        <label for="regPassword">
                            <i class="fas fa-lock"></i> Пароль
                        </label>
                        <input type="password" id="regPassword" name="password" required 
                               placeholder="Придумайте пароль">
                    </div>
                    <div class="form-group">
                        <label for="regConfirmPassword">
                            <i class="fas fa-lock"></i> Подтвердите пароль
                        </label>
                        <input type="password" id="regConfirmPassword" name="confirm_password" required 
                               placeholder="Повторите пароль">
                    </div>
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-user-plus"></i> Зарегистрироваться
                    </button>
                </form>
                <div class="form-footer">
                    <p>Уже есть аккаунт? <a href="#" class="switch-to-login">Войти</a></p>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const loginBtn = document.getElementById('loginBtn');
        const registerBtn = document.getElementById('registerBtn');
        const loginModal = document.getElementById('loginModal');
        const registerModal = document.getElementById('registerModal');
        const closeBtns = document.querySelectorAll('.modal-close');
        const switchToRegister = document.querySelector('.switch-to-register');
        const switchToLogin = document.querySelector('.switch-to-login');
        
        if (loginBtn && loginModal) {
            loginBtn.addEventListener('click', () => loginModal.style.display = 'flex');
        }
        
        if (registerBtn && registerModal) {
            registerBtn.addEventListener('click', () => registerModal.style.display = 'flex');
        }
        
        closeBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                this.closest('.modal').style.display = 'none';
            });
        });
        
        if (switchToRegister && loginModal && registerModal) {
            switchToRegister.addEventListener('click', (e) => {
                e.preventDefault();
                loginModal.style.display = 'none';
                registerModal.style.display = 'flex';
            });
        }
        
        if (switchToLogin && loginModal && registerModal) {
            switchToLogin.addEventListener('click', (e) => {
                e.preventDefault();
                registerModal.style.display = 'none';
                loginModal.style.display = 'flex';
            });
        }
        
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.style.display = 'none';
                }
            });
        });
        
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        
        if (loginForm) {
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const data = Object.fromEntries(formData);
                
                alert('Вход выполнен! (Демо)');
                this.closest('.modal').style.display = 'none';
            });
        }
        
        if (registerForm) {
            registerForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const data = Object.fromEntries(formData);
                
                if (data.password !== data.confirm_password) {
                    alert('Пароли не совпадают!');
                    return;
                }
                alert('Регистрация успешна! (Демо)');
                this.closest('.modal').style.display = 'none';
            });
        }
        
        document.addEventListener('click', function(e) {
            if (e.target.closest('.add-to-cart-btn') || e.target.closest('.btn-add-to-cart')) {
                e.preventDefault();
                const btn = e.target.closest('.add-to-cart-btn') || e.target.closest('.btn-add-to-cart');
                const productCard = btn.closest('.product-card') || btn.closest('.shop-product');
                const productName = productCard.querySelector('.product-title').textContent;
                const productPrice = productCard.querySelector('.product-price').textContent;
                
                alert(`Товар "${productName}" добавлен в корзину!\nЦена: ${productPrice}`);
                
                const originalHTML = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Добавлено';
                btn.style.background = '#27ae60';
                
                setTimeout(() => {
                    btn.innerHTML = originalHTML;
                    btn.style.background = '';
                }, 2000);
            }
        });
        
        const currentPage = '<?php echo $page; ?>';
        const menuLinks = document.querySelectorAll('.nav-menu a');
        
        menuLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (href && href.includes('page=' + currentPage)) {
                link.classList.add('active');
            }
        });
    });
    
    <?php if($page == 'shop'): ?>
    function showProductDetails(productId) {
        alert('Детали товара ID: ' + productId + '\n\nВ реальном проекте здесь будет модальное окно с полной информацией о товаре.');
    }
    
    const productModal = document.getElementById('productModal');
    if (productModal) {
        productModal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.style.display = 'none';
            }
        });
    }
    <?php endif; ?>
    
    <?php if($page == 'contacts'): ?>
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            
            alert('Сообщение отправлено!\n\nМы свяжемся с вами в ближайшее время.');
            
            this.reset();
        });
    }
    
    <?php endif; ?>
    </script>
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Вход в аккаунт</h2>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <form id="loginForm" class="auth-form">
                    <input type="hidden" name="action" value="login">
                    
                    <div class="form-group">
                        <label for="loginUsername">
                            <i class="fas fa-user"></i> Имя пользователя
                        </label>
                        <input type="text" id="loginUsername" name="username" required 
                               placeholder="Введите имя пользователя">
                    </div>
                    <div class="form-group">
                        <label for="loginPassword">
                            <i class="fas fa-lock"></i> Пароль
                        </label>
                        <input type="password" id="loginPassword" name="password" required 
                               placeholder="Введите пароль">
                    </div>
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-sign-in-alt"></i> Войти
                    </button>
                </form>
                <div class="form-footer">
                    <p>Нет аккаунта? <a href="#" class="switch-to-register">Зарегистрироваться</a></p>
                </div>
            </div>
        </div>
    </div>

    <div id="registerModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Регистрация</h2>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <form id="registerForm" class="auth-form">
                    <input type="hidden" name="action" value="register">
                    
                    <div class="form-group">
                        <label for="regUsername">
                            <i class="fas fa-user"></i> Имя пользователя
                        </label>
                        <input type="text" id="regUsername" name="username" required 
                               placeholder="Придумайте имя пользователя">
                    </div>
                    <div class="form-group">
                        <label for="regEmail">
                            <i class="fas fa-envelope"></i> Email
                        </label>
                        <input type="email" id="regEmail" name="email" required 
                               placeholder="Введите ваш email">
                    </div>
                    <div class="form-group">
                        <label for="regPassword">
                            <i class="fas fa-lock"></i> Пароль
                        </label>
                        <input type="password" id="regPassword" name="password" required 
                               placeholder="Придумайте пароль (мин. 6 символов)">
                    </div>
                    <div class="form-group">
                        <label for="regConfirmPassword">
                            <i class="fas fa-lock"></i> Подтвердите пароль
                        </label>
                        <input type="password" id="regConfirmPassword" name="confirm_password" required 
                               placeholder="Повторите пароль">
                    </div>
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-user-plus"></i> Зарегистрироваться
                    </button>
                </form>
                <div class="form-footer">
                    <p>Уже есть аккаунт? <a href="#" class="switch-to-login">Войти</a></p>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    // Глобальные функции для открытия модальных окон
    function showLoginModal() {
        document.getElementById('loginModal').style.display = 'flex';
    }
    
    function showRegisterModal() {
        document.getElementById('registerModal').style.display = 'flex';
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        // Модальные окна авторизации
        const loginModal = document.getElementById('loginModal');
        const registerModal = document.getElementById('registerModal');
        const closeBtns = document.querySelectorAll('.modal-close');
        const switchToRegister = document.querySelector('.switch-to-register');
        const switchToLogin = document.querySelector('.switch-to-login');
        
        closeBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                this.closest('.modal').style.display = 'none';
            });
        });
        
        if (switchToRegister && loginModal && registerModal) {
            switchToRegister.addEventListener('click', (e) => {
                e.preventDefault();
                loginModal.style.display = 'none';
                registerModal.style.display = 'flex';
            });
        }
        
        if (switchToLogin && loginModal && registerModal) {
            switchToLogin.addEventListener('click', (e) => {
                e.preventDefault();
                registerModal.style.display = 'none';
                loginModal.style.display = 'flex';
            });
        }
        
        // Закрытие модальных окон по клику вне окна
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.style.display = 'none';
                }
            });
        });
        
        // AJAX обработка форм авторизации
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        
        if (loginForm) {
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                
                fetch('auth.php?action=login', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        location.reload();
                    } else {
                        alert('Ошибка: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Ошибка соединения с сервером');
                });
            });
        }
        
        if (registerForm) {
            registerForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                
                // Проверка паролей
                const password = document.getElementById('regPassword').value;
                const confirmPassword = document.getElementById('regConfirmPassword').value;
                
                if (password !== confirmPassword) {
                    alert('Пароли не совпадают!');
                    return;
                }
                
                if (password.length < 6) {
                    alert('Пароль должен содержать не менее 6 символов!');
                    return;
                }
                
                fetch('auth.php?action=register', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        alert('Регистрация успешна! Теперь вы можете войти в систему.');
                        this.reset();
                        showLoginModal();
                    } else {
                        alert('Ошибка: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Ошибка соединения с сервером');
                });
            });
        }
        
        // Подсветка активной ссылки в меню
        const currentPage = '<?php echo $page; ?>';
        const menuLinks = document.querySelectorAll('.nav-menu a');
        
        menuLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (href && href.includes('page=' + currentPage)) {
                link.classList.add('active');
            }
        });
    });
    </script>
</body>
</html>   
</body>
</html>