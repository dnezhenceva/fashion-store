<?php
include 'config.php';

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id <= 0) {
    header('Location: index.php?page=shop');
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if (!$product) {
        header('Location: index.php?page=shop');
        exit;
    }
} catch(Exception $e) {
    header('Location: index.php?page=shop');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Fashion Store</title>
    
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
        
        .auth-section {
            display: flex;
            gap: 10px;
        }
        
        /* Детали товара */
        .product-detail-section {
            padding: 60px 0;
            background: white;
        }
        
        .breadcrumb {
            margin-bottom: 30px;
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
        }
        
        .product-detail-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
        }
        
        .product-images {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .product-images img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        .product-info-detail h1 {
            font-size: 36px;
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        .product-category-detail {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 18px;
        }
        
        .product-price-detail {
            font-size: 32px;
            font-weight: bold;
            color: #e74c3c;
            margin-bottom: 20px;
        }
        
        .product-description-detail {
            color: #5d6d7e;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
        }
        
        .stock-info-detail {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 30px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .stock-badge {
            padding: 8px 20px;
            border-radius: 20px;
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
        
        .specifications {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        
        .specifications h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 22px;
        }
        
        .specifications-content {
            color: #5d6d7e;
            white-space: pre-line;
            line-height: 1.6;
        }
        
        .product-actions-detail {
            display: flex;
            gap: 20px;
        }
        
        .btn-add-to-cart-detail {
            flex: 1;
            padding: 18px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.3s;
        }
        
        .btn-add-to-cart-detail:hover {
            background: #c0392b;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(231, 76, 60, 0.3);
        }
        
        .btn-add-to-wishlist {
            width: 60px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 24px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-add-to-wishlist:hover {
            background: #5a67d8;
            transform: scale(1.1);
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
        @media (max-width: 992px) {
            .product-detail-container {
                grid-template-columns: 1fr;
            }
            
            .product-images {
                max-width: 500px;
                margin: 0 auto;
            }
        }
        
        @media (max-width: 768px) {
            .product-info-detail h1 {
                font-size: 28px;
            }
            
            .product-price-detail {
                font-size: 28px;
            }
            
            .product-actions-detail {
                flex-direction: column;
            }
            
            .btn-add-to-wishlist {
                width: 100%;
                height: 60px;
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
                </ul>
                
                <div class="auth-section">
                    <?php if(isLoggedIn()): ?>
                        <span style="font-weight: bold; color: #2c3e50;">Привет, <?php echo $_SESSION['username']; ?>!</span>
                        <a href="logout.php" style="color: #e74c3c; text-decoration: none; font-weight: bold;">Выйти</a>
                    <?php else: ?>
                        <a href="index.php?page=login" style="color: #667eea; text-decoration: none; font-weight: bold;">Войти</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>
    
    <section class="product-detail-section">
        <div class="container">
            <div class="breadcrumb">
                <a href="index.php?page=home">Главная</a> &gt; 
                <a href="index.php?page=shop">Магазин</a> &gt; 
                <span><?php echo htmlspecialchars($product['name']); ?></span>
            </div>
            
            <div class="product-detail-container">
                <div class="product-images">
                    <img src="<?php echo getImagePath($product['image_url'], $product['name']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                
                <div class="product-info-detail">
                    <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                    <div class="product-category-detail">Категория: <?php echo htmlspecialchars($product['category']); ?></div>
                    <div class="product-price-detail"><?php echo number_format($product['price'], 0, ',', ' '); ?> ₽</div>
                    
                    <div class="stock-info-detail">
                        <span>Наличие:</span>
                        <span class="stock-badge <?php echo $product['stock_quantity'] > 10 ? 'in-stock' : ($product['stock_quantity'] > 0 ? 'low-stock' : 'out-stock'); ?>">
                            <?php echo $product['stock_quantity'] > 10 ? 'В наличии' : ($product['stock_quantity'] > 0 ? 'Мало (' . $product['stock_quantity'] . ' шт.)' : 'Нет в наличии'); ?>
                        </span>
                    </div>
                    
                    <p class="product-description-detail"><?php echo htmlspecialchars($product['description']); ?></p>
                    
                    <?php if(!empty($product['details'])): ?>
                    <div class="specifications">
                        <h3><i class="fas fa-info-circle"></i> Характеристики</h3>
                        <div class="specifications-content">
                            <?php echo htmlspecialchars($product['details']); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="product-actions-detail">
                        <button class="btn-add-to-cart-detail" onclick="addToCart(<?php echo $product['id']; ?>)">
                            <i class="fas fa-shopping-cart"></i> Добавить в корзину
                        </button>
                        
                        <?php if(isLoggedIn()): ?>
                        <button class="btn-add-to-wishlist" onclick="addToWishlist(<?php echo $product['id']; ?>)">
                            <i class="far fa-heart"></i>
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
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
                        <li><a href="index.php?page=about" style="color: #bdc3c7; text-decoration: none;">О нас</a></li>
                        <li><a href="index.php?page=contacts" style="color: #bdc3c7; text-decoration: none;">Контакты</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Fashion Store. Все права защищены.</p>
            </div>
        </div>
    </footer>
    
    <script>
    function addToCart(productId) {
        alert('Товар добавлен в корзину!');
    }
    
    function addToWishlist(productId) {
        fetch('wishlist_action.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=add&product_id=' + productId
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('Товар добавлен в список покупок!');
                const heartIcon = document.querySelector('.btn-add-to-wishlist i');
                heartIcon.classList.remove('far');
                heartIcon.classList.add('fas');
            } else {
                alert('Ошибка: ' + data.message);
            }
        });
    }
    <?php if(isLoggedIn()): ?>
<button class="btn-add-to-wishlist" onclick="addToWishlist(<?php echo $product['id']; ?>)">
    <i class="far fa-heart"></i>
</button>
<?php endif; ?>
    </script>
</body>
</html>