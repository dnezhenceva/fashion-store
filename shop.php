<?php
$selected_category = isset($_GET['category']) ? $_GET['category'] : '';
$view_mode = isset($_GET['view']) ? $_GET['view'] : 'grid';
?>

<section class="page-header">
    <div class="container">
        <h1 class="page-title">Магазин одежды</h1>
        <p class="page-subtitle">Все товары в нашем магазине</p>
    </div>
</section>

<section class="shop-controls">
    <div class="container">
        <div class="shop-controls-top">
            <div class="shop-filters">
                <h3>Фильтр по категориям:</h3>
                <div class="filter-buttons">
                    <a href="index.php?page=shop&view=<?php echo $view_mode; ?>" 
                       class="filter-btn <?php echo ($selected_category == '') ? 'active' : ''; ?>">
                        Все товары
                    </a>
                    <?php
                    try {
                        $stmt = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category");
                        $categories = $stmt->fetchAll();
                        
                        foreach($categories as $cat):
                    ?>
                    <a href="index.php?page=shop&category=<?php echo urlencode($cat['category']); ?>&view=<?php echo $view_mode; ?>" 
                       class="filter-btn <?php echo ($selected_category == $cat['category']) ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($cat['category']); ?>
                    </a>
                    <?php endforeach; } catch(Exception $e) { } ?>
                </div>
            </div>
            
            <div class="view-options">
                <span style="margin-right: 20px; font-weight: bold;">Вид:</span>
                <a href="index.php?page=shop&category=<?php echo urlencode($selected_category); ?>&view=grid" 
                   class="view-btn <?php echo ($view_mode == 'grid') ? 'active' : ''; ?>" 
                   style="padding: 8px 15px; background: <?php echo ($view_mode == 'grid') ? '#667eea' : '#ecf0f1'; ?>; color: <?php echo ($view_mode == 'grid') ? 'white' : '#333'; ?>; text-decoration: none; border-radius: 5px; margin-right: 10px;">
                    <i class="fas fa-th"></i> Сетка
                </a>
                <a href="index.php?page=shop&category=<?php echo urlencode($selected_category); ?>&view=table" 
                   class="view-btn <?php echo ($view_mode == 'table') ? 'active' : ''; ?>" 
                   style="padding: 8px 15px; background: <?php echo ($view_mode == 'table') ? '#667eea' : '#ecf0f1'; ?>; color: <?php echo ($view_mode == 'table') ? 'white' : '#333'; ?>; text-decoration: none; border-radius: 5px;">
                    <i class="fas fa-list"></i> Таблица
                </a>
            </div>
        </div>
        
        <div class="view-options">
            <span>Найдено товаров: 
                <?php
                try {
                    if($selected_category) {
                        $stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category = ?");
                        $stmt->execute([$selected_category]);
                    } else {
                        $stmt = $pdo->query("SELECT COUNT(*) FROM products");
                    }
                    $count = $stmt->fetchColumn();
                    echo $count;
                } catch(Exception $e) {
                    echo "0";
                }
                ?>
            </span>
        </div>
    </div>
</section>

<section class="shop-products">
    <div class="container">
        <?php if($view_mode == 'grid'): ?>
        <div class="products-grid shop-grid">
            <?php
            try {
                if($selected_category) {
                    $sql = "SELECT * FROM products WHERE category = ? ORDER BY name";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$selected_category]);
                } else {
                    $sql = "SELECT * FROM products ORDER BY name";
                    $stmt = $pdo->query($sql);
                }
                
                $products = $stmt->fetchAll();
                
                if(count($products) > 0):
                    foreach($products as $product):
                        $stock_class = $product['stock_quantity'] > 10 ? 'in-stock' : 
                                      ($product['stock_quantity'] > 0 ? 'low-stock' : 'out-stock');
                        $stock_text = $product['stock_quantity'] > 10 ? 'В наличии' : 
                                     ($product['stock_quantity'] > 0 ? 'Мало' : 'Нет в наличии');
            ?>
            <div class="product-card shop-product">
                <div class="product-image">
                    <img src="<?php echo getImagePath($product['image_url'], $product['name']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <div class="product-badge <?php echo $stock_class; ?>">
                        <?php echo $stock_text; ?>
                    </div>
                    
                    <?php if(isLoggedIn()): ?>
                    <button class="wishlist-btn-shop" onclick="addToWishlist(<?php echo $product['id']; ?>, this)">
                        <i class="far fa-heart"></i>
                    </button>
                    <?php endif; ?>
                    
                    <div class="product-overlay">
                        <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="view-details-btn">
                            <i class="fas fa-eye"></i> Подробнее
                        </a>
                    </div>
                </div>
                <div class="product-info">
                    <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="product-category"><?php echo htmlspecialchars($product['category']); ?></p>
                    <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                    
                    <div class="product-details">
                        <div class="detail-row">
                            <span>Наличие:</span>
                            <span class="stock-count"><?php echo $product['stock_quantity']; ?> шт.</span>
                        </div>
                        <div class="detail-row">
                            <span>Цена:</span>
                            <span class="product-price"><?php echo number_format($product['price'], 0, ',', ' '); ?> ₽</span>
                        </div>
                    </div>
                    
                    <div class="product-actions">
                        <button class="btn-add-to-cart" onclick="addToCart(<?php echo $product['id']; ?>)">
                            <i class="fas fa-shopping-cart"></i> В корзину
                        </button>
                        <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn-details">
                            <i class="fas fa-info-circle"></i> Подробнее
                        </a>
                    </div>
                </div>
            </div>
            <?php 
                    endforeach;
                else:
            ?>
            <div class="no-products">
                <i class="fas fa-search"></i>
                <h3>Товары не найдены</h3>
                <p>Попробуйте выбрать другую категорию</p>
            </div>
            <?php 
                endif;
            } catch(Exception $e) { 
            ?>
            <div class="no-products">
                <i class="fas fa-exclamation-triangle"></i>
                <h3>Ошибка загрузки товаров</h3>
                <p>Попробуйте обновить страницу позже</p>
            </div>
            <?php } ?>
        </div>
        
        <?php else: ?>
        <div class="products-table-container">
            <table class="products-table">
                <thead>
                    <tr>
                        <th>Изображение</th>
                        <th>Название</th>
                        <th>Категория</th>
                        <th>Описание</th>
                        <th>Цена</th>
                        <th>Наличие</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    try {
                        if($selected_category) {
                            $sql = "SELECT * FROM products WHERE category = ? ORDER BY name";
                            $stmt = $pdo->prepare($sql);
                            $stmt->execute([$selected_category]);
                        } else {
                            $sql = "SELECT * FROM products ORDER BY name";
                            $stmt = $pdo->query($sql);
                        }
                        
                        $products = $stmt->fetchAll();
                        
                        if(count($products) > 0):
                            foreach($products as $product):
                            
                    ?>
                    <tr>
                        <td>
                            <img src="<?php echo getImagePath($product['image_url'], $product['name']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 style="width: 80px; height: 80px; object-fit: cover; border-radius: 5px;">
                        </td>
                        <td style="font-weight: bold;"><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo htmlspecialchars($product['category']); ?></td>
                        <td style="max-width: 300px;"><?php echo htmlspecialchars($product['description']); ?></td>
                        <td style="font-weight: bold; color: #e74c3c;">
                            <?php echo number_format($product['price'], 0, ',', ' '); ?> ₽
                        </td>
                        <td>
                            <span style="padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; 
                                  background: <?php echo $product['stock_quantity'] > 10 ? '#27ae60' : ($product['stock_quantity'] > 0 ? '#f39c12' : '#e74c3c'); ?>; 
                                  color: white;">
                                <?php echo $product['stock_quantity']; ?> шт.
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 10px;">
                                <button onclick="addToCart(<?php echo $product['id']; ?>)" 
                                        style="padding: 8px 15px; background: #e74c3c; color: white; border: none; border-radius: 5px; cursor: pointer;">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                                
                                <?php if(isLoggedIn()): ?>
                                <button onclick="addToWishlist(<?php echo $product['id']; ?>)" 
                                        style="padding: 8px 15px; background: #e74c3c; color: white; border: none; border-radius: 5px; cursor: pointer;">
                                    <i class="far fa-heart"></i>
                                </button>
                                <?php endif; ?>
                                
                                <a href="product_detail.php?id=<?php echo $product['id']; ?>" 
                                   style="padding: 8px 15px; background: #667eea; color: white; text-decoration: none; border-radius: 5px;">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                            endforeach;
                        else:
                    ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #7f8c8d;">
                            <i class="fas fa-search" style="font-size: 48px; margin-bottom: 20px; display: block;"></i>
                            <h3>Товары не найдены</h3>
                            <p>Попробуйте выбрать другую категорию</p>
                        </td>
                    </tr>
                    <?php 
                        endif;
                    } catch(Exception $e) { 
                    ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #e74c3c;">
                            <i class="fas fa-exclamation-triangle" style="font-size: 48px; margin-bottom: 20px; display: block;"></i>
                            <h3>Ошибка загрузки товаров</h3>
                            <p>Попробуйте обновить страницу позже</p>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
.products-table-container {
    overflow-x: auto;
    margin-top: 30px;
}

.products-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.products-table th {
    background: #667eea;
    color: white;
    padding: 20px;
    text-align: left;
    font-weight: 600;
}

.products-table td {
    padding: 20px;
    border-bottom: 1px solid #ecf0f1;
    vertical-align: middle;
}

.products-table tr:hover {
    background: #f8f9fa;
}

.products-table tr:last-child td {
    border-bottom: none;
}

/* Стили для кнопки "В избранное" в режиме сетки */
.wishlist-btn-shop {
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

.wishlist-btn-shop:hover {
    background: #e74c3c;
    color: white;
    transform: scale(1.1);
}

.wishlist-btn-shop.active {
    background: #e74c3c;
    color: white;
}

.wishlist-btn-shop i.fas {
    color: #e74c3c;
}

/* Адаптивность для кнопки избранного */
@media (max-width: 768px) {
    .wishlist-btn-shop {
        width: 35px;
        height: 35px;
        font-size: 16px;
        top: 10px;
        left: 10px;
    }
}
</style>

<script>
function addToCart(productId) {
    alert('Товар добавлен в корзину!');
}

function addToWishlist(productId, button = null) {
    <?php if(!isLoggedIn()): ?>
    alert('Для добавления в избранное необходимо войти в систему');
    return;
    <?php endif; ?>
    
    let targetButton = button;
    
    if (!targetButton && event) {
        targetButton = event.target.closest('button');
    }
    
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
            if (targetButton) {
                const heartIcon = targetButton.querySelector('i');
                if (heartIcon) {
                    heartIcon.classList.remove('far');
                    heartIcon.classList.add('fas');
                    targetButton.classList.add('active');
                    
                    targetButton.style.transform = 'scale(1.2)';
                    setTimeout(() => {
                        targetButton.style.transform = 'scale(1)';
                    }, 300);
                }
            }
            alert('Товар добавлен в список покупок!');
        } else {
            if (data.message.includes('уже в списке')) {
                if (targetButton) {
                    const heartIcon = targetButton.querySelector('i');
                    if (heartIcon) {
                        heartIcon.classList.remove('far');
                        heartIcon.classList.add('fas');
                        targetButton.classList.add('active');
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

document.addEventListener('DOMContentLoaded', function() {
    <?php if(isLoggedIn()): ?>
    fetch('wishlist_action.php?action=get_wishlist_ids')
        .then(response => response.json())
        .then(data => {
            if(data.success && data.wishlist_ids) {
                data.wishlist_ids.forEach(productId => {
                    const wishlistBtn = document.querySelector(`.wishlist-btn-shop[onclick*="${productId}"]`);
                    if (wishlistBtn) {
                        const heartIcon = wishlistBtn.querySelector('i');
                        if (heartIcon) {
                            heartIcon.classList.remove('far');
                            heartIcon.classList.add('fas');
                            wishlistBtn.classList.add('active');
                        }
                    }
                });
            }
        })
        .catch(error => console.error('Error loading wishlist:', error));
    <?php endif; ?>
});
</script>