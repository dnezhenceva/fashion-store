<!-- Герой секция -->
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title">Модная одежда для вашего стиля</h1>
        <p class="hero-subtitle">Откройте для себя новые коллекции от ведущих брендов. Качество, стиль и доступные цены в одном месте.</p>
        <div class="hero-buttons">
            <a href="index.php?page=shop" class="hero-btn primary">
                <i class="fas fa-shopping-bag"></i> Смотреть каталог
            </a>
            <a href="index.php?page=about" class="hero-btn secondary">
                <i class="fas fa-info-circle"></i> О магазине
            </a>
        </div>
    </div>
</section>

<!-- Особенности -->
<section class="features-section">
    <div class="container">
        <h2 class="section-title">Почему выбирают нас</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h3>Быстрая доставка</h3>
                <p>Доставка по всей России за 3-7 дней. Бесплатно при заказе от 5000₽</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-award"></i>
                </div>
                <h3>Гарантия качества</h3>
                <p>Все товары проходят проверку качества перед отправкой</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <h3>Удобная оплата</h3>
                <p>Наличные, карты, онлайн-платежи и рассрочка</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>Поддержка 24/7</h3>
                <p>Наши консультанты всегда готовы помочь с выбором</p>
            </div>
        </div>
    </div>
</section>



<!-- Популярные товары -->
<section class="featured-products">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Популярные товары</h2>
            <a href="index.php?page=shop" class="view-all">
                Смотреть все <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
        <div class="products-grid">
            <?php
            try {
                // Получаем 4 популярных товара (с сортировкой по цене или наличию)
                $stmt = $pdo->query("SELECT * FROM products WHERE stock_quantity > 0 AND price > 0 ORDER BY RAND() LIMIT 4");
                $products = $stmt->fetchAll();
                
                if(count($products) > 0):
                    foreach($products as $product):
                        // Определяем класс доступности
                        $stock_class = $product['stock_quantity'] > 10 ? 'in-stock' : 
                                      ($product['stock_quantity'] > 0 ? 'low-stock' : 'out-stock');
                        $stock_text = $product['stock_quantity'] > 10 ? 'В наличии' : 
                                     ($product['stock_quantity'] > 0 ? 'Мало' : 'Нет в наличии');
            ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="<?php echo getImagePath($product['image_url'], $product['name']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <div class="product-badge <?php echo $stock_class; ?>">
                        <?php echo $stock_text; ?>
                    </div>
                    
                    <!-- Кнопка "В избранное" -->
                    <?php if(isLoggedIn()): ?>
                    <button class="wishlist-btn" onclick="addToWishlist(<?php echo $product['id']; ?>, this)">
                        <i class="far fa-heart"></i>
                    </button>
                    <?php endif; ?>
                </div>
                
                <div class="product-info">
                    <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="product-category"><?php echo htmlspecialchars($product['category']); ?></p>
                    <p class="product-description"><?php echo htmlspecialchars(mb_strimwidth($product['description'], 0, 100, '...')); ?></p>
                    
                    <div class="product-footer">
                        <span class="product-price"><?php echo number_format($product['price'], 0, ',', ' '); ?> ₽</span>
                        <button class="add-to-cart-btn" onclick="addToCart(<?php echo $product['id']; ?>)">
                            <i class="fas fa-shopping-cart"></i> В корзину
                        </button>
                    </div>
                </div>
            </div>
            <?php 
                    endforeach;
                else:
                    // Если товаров нет, показываем сообщение
            ?>
            <div class="no-products-message" style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                <i class="fas fa-store-slash" style="font-size: 48px; color: #bdc3c7; margin-bottom: 20px;"></i>
                <h3 style="color: #7f8c8d; margin-bottom: 15px;">Скоро появятся новые товары!</h3>
                <p style="color: #95a5a6;">Мы работаем над пополнением ассортимента</p>
                <a href="index.php?page=about" style="display: inline-block; margin-top: 20px; padding: 10px 25px; background: #667eea; color: white; text-decoration: none; border-radius: 25px;">
                    Узнать о нас больше
                </a>
            </div>
            <?php 
                endif;
            } catch(Exception $e) { 
                // В случае ошибки БД показываем сообщение
            ?>
            <div class="error-message" style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #e74c3c;">
                <i class="fas fa-exclamation-triangle" style="font-size: 48px; margin-bottom: 20px;"></i>
                <h3 style="margin-bottom: 15px;">Технические работы</h3>
                <p>Каталог временно недоступен. Приносим извинения за неудобства!</p>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<style>
/* Стили для кнопки "В избранное" на главной */
.wishlist-btn {
    position: absolute;
    top: 15px;
    left: 15px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: white;
    border: none;
    color: #e74c3c;
    font-size: 20px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    z-index: 10;
}

.wishlist-btn:hover {
    background: #e74c3c;
    color: white;
    transform: scale(1.1);
}

.wishlist-btn.active {
    background: #e74c3c;
    color: white;
}

.wishlist-btn i.fas {
    color: #e74c3c;
}

/* Стили для бейджа наличия товара */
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

/* Адаптивность */
@media (max-width: 768px) {
    .wishlist-btn {
        width: 35px;
        height: 35px;
        font-size: 16px;
        top: 10px;
        left: 10px;
    }
    
    .product-badge {
        padding: 6px 15px;
        font-size: 10px;
    }
}
</style>

<script>
// Функция добавления в корзину
function addToCart(productId) {
    alert('Товар добавлен в корзину!');
    // Здесь будет AJAX запрос
}

// Функция добавления в избранное
function addToWishlist(productId, button) {
    <?php if(!isLoggedIn()): ?>
    alert('Для добавления в избранное необходимо войти в систему');
    return;
    <?php endif; ?>
    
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
            if (button) {
                const heartIcon = button.querySelector('i');
                if (heartIcon) {
                    heartIcon.classList.remove('far');
                    heartIcon.classList.add('fas');
                    button.classList.add('active');
                    
                    // Анимация подтверждения
                    button.style.transform = 'scale(1.2)';
                    setTimeout(() => {
                        button.style.transform = 'scale(1)';
                    }, 300);
                }
            }
            alert('Товар добавлен в список покупок!');
        } else {
            if (data.message.includes('уже в списке')) {
                if (button) {
                    const heartIcon = button.querySelector('i');
                    if (heartIcon) {
                        heartIcon.classList.remove('far');
                        heartIcon.classList.add('fas');
                        button.classList.add('active');
                    }
                }
                alert('Этот товар уже в вашем списке покупок!');
            } else {
                alert('Ошибка: ' + data.message);
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Произошла ошибка при добавлении в избранное');
    });
}
</script>