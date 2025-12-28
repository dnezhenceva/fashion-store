<?php
include 'config.php';

if (!isLoggedIn()) {
    header('Location: index.php?page=login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'remove' && isset($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
        
        try {
            $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$_SESSION['user_id'], $product_id]);
        } catch(Exception $e) {
            $error = 'Ошибка при удалении товара';
        }
    }
}

try {
    $stmt = $pdo->prepare("
        SELECT p.*, w.id as wishlist_id 
        FROM wishlist w 
        JOIN products p ON w.product_id = p.id 
        WHERE w.user_id = ? 
        ORDER BY w.added_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $wishlist_items = $stmt->fetchAll();
} catch(Exception $e) {
    $wishlist_items = [];
    $error = 'Ошибка загрузки списка покупок';
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Список покупок - Fashion Store</title>
    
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
        
        /* Список покупок */
        .wishlist-section {
            padding: 60px 0;
        }
        
        .page-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .page-title {
            font-size: 36px;
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        .page-subtitle {
            color: #7f8c8d;
            font-size: 18px;
        }
        
        .wishlist-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .wishlist-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #ecf0f1;
        }
        
        .wishlist-count {
            font-size: 18px;
            color: #667eea;
            font-weight: bold;
        }
        
        .empty-wishlist {
            text-align: center;
            padding: 60px 20px;
            color: #7f8c8d;
        }
        
        .empty-wishlist i {
            font-size: 64px;
            margin-bottom: 20px;
            color: #bdc3c7;
        }
        
        .empty-wishlist h3 {
            margin-bottom: 15px;
            color: #2c3e50;
        }
        
        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .wishlist-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            display: flex;
            gap: 20px;
            align-items: center;
            transition: all 0.3s;
        }
        
        .wishlist-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .wishlist-image {
            width: 100px;
            height: 100px;
            border-radius: 10px;
            overflow: hidden;
            flex-shrink: 0;
        }
        
        .wishlist-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .wishlist-info {
            flex: 1;
        }
        
        .wishlist-info h3 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .wishlist-price {
            color: #e74c3c;
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 10px;
        }
        
        .wishlist-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-view {
            padding: 8px 15px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-remove {
            padding: 8px 15px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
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
        
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #34495e;
            color: #95a5a6;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .wishlist-grid {
                grid-template-columns: 1fr;
            }
            
            .wishlist-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .wishlist-item {
                flex-direction: column;
                text-align: center;
            }
            
            .wishlist-image {
                width: 150px;
                height: 150px;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <a href="index.php">
                        <i class="fas fa-tshirt"></i>
                        <span>Fashion Store</span>
                    </a>
                </div>
                
                <ul class="nav-menu">
                    <li><a href="index.php?page=home"><i class="fas fa-home"></i> Главная</a></li>
                    <li><a href="index.php?page=shop"><i class="fas fa-store"></i> Магазин</a></li>
                    <li><a href="index.php?page=about"><i class="fas fa-info-circle"></i> О нас</a></li>
                    <li><a href="index.php?page=contacts"><i class="fas fa-address-book"></i> Контакты</a></li>
                    <li><a href="wishlist.php"><i class="fas fa-heart"></i> Список покупок</a></li>
                </ul>
                
                <div class="auth-section">
                    <span style="font-weight: bold; color: #2c3e50;">Привет, <?php echo $_SESSION['username']; ?>!</span>
                    <a href="logout.php" style="color: #e74c3c; text-decoration: none; font-weight: bold; margin-left: 15px;">Выйти</a>
                </div>
            </nav>
        </div>
    </header>
    
    <section class="wishlist-section">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Мой список покупок</h1>
                <p class="page-subtitle">Товары, которые вы добавили в избранное</p>
            </div>
            
            <div class="wishlist-container">
                <div class="wishlist-header">
                    <h2>Избранные товары</h2>
                    <div class="wishlist-count">Всего: <?php echo count($wishlist_items); ?> товаров</div>
                </div>
                
                <?php if (count($wishlist_items) > 0): ?>
                    <div class="wishlist-grid">
                        <?php foreach($wishlist_items as $item): ?>
                            <div class="wishlist-item">
                                <div class="wishlist-image">
                                    <img src="<?php echo getImagePath($item['image_url'], $item['name']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['name']); ?>">
                                </div>
                                
                                <div class="wishlist-info">
                                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <div class="wishlist-price"><?php echo number_format($item['price'], 0, ',', ' '); ?> ₽</div>
                                    <p style="color: #7f8c8d; font-size: 14px; margin-bottom: 10px;"><?php echo htmlspecialchars($item['category']); ?></p>
                                    
                                    <div class="wishlist-actions">
                                        <a href="product_detail.php?id=<?php echo $item['id']; ?>" class="btn-view">
                                            <i class="fas fa-eye"></i> Подробнее
                                        </a>
                                        
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                            <button type="submit" class="btn-remove" onclick="return confirm('Удалить товар из списка покупок?')">
                                                <i class="fas fa-trash"></i> Удалить
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-wishlist">
                        <i class="far fa-heart"></i>
                        <h3>Ваш список покупок пуст</h3>
                        <p>Добавляйте товары в избранное, нажав на сердечко на странице товара</p>
                        <a href="index.php?page=shop" style="display: inline-block; margin-top: 20px; padding: 12px 30px; background: #667eea; color: white; text-decoration: none; border-radius: 25px; font-weight: bold;">
                            <i class="fas fa-shopping-bag"></i> Перейти в магазин
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Fashion Store</h3>
                    <p>Интернет-магазин модной одежды. Качество, стиль и доступные цены.</p>
                </div>
                
                <div class="footer-section">
                    <h3>Контакты</h3>
                    <p><i class="fas fa-phone"></i> +7 (999) 123-45-67</p>
                    <p><i class="fas fa-envelope"></i> info@fashionstore.ru</p>
                </div>
                
                <div class="footer-section">
                    <h3>Навигация</h3>
                    <ul>
                        <li><a href="index.php?page=home" style="color: #bdc3c7; text-decoration: none;">Главная</a></li>
                        <li><a href="index.php?page=shop" style="color: #bdc3c7; text-decoration: none;">Магазин</a></li>
                        <li><a href="wishlist.php" style="color: #bdc3c7; text-decoration: none;">Список покупок</a></li>
                        <li><a href="feedback.php" style="color: #bdc3c7; text-decoration: none;">Обратная связь</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Fashion Store. Все права защищены.</p>
            </div>
        </div>
    </footer>
</body>
</html>