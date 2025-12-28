<?php
// Проверяем, не запущена ли уже сессия
if (session_id() == '') {
    session_start();
}

$host = 'localhost';
$dbname = 'clothing_store';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
// Функция для получения пути к изображению
function getImagePath($image_name, $product_name = '') {
    if (empty($image_name)) {
        // Используем красивые цветные заглушки для разных категорий
        $colors = [
            'Джинсы' => '#667eea',
            'Куртки' => '#764ba2',
            'Платья' => '#27ae60',
            'Свитшоты' => '#e74c3c',
            'Футболки' => '#3498db',
            'Рубашки' => '#f39c12'
        ];
        
        $category_color = '#667eea'; // Цвет по умолчанию
        foreach($colors as $cat => $color) {
            if (stripos($product_name, $cat) !== false) {
                $category_color = $color;
                break;
            }
        }
        
        return 'https://via.placeholder.com/400x300/' . substr($category_color, 1) . '/ffffff?text=' . urlencode(substr($product_name ?: 'Товар', 0, 20));
    }
    
    $base_name = pathinfo($image_name, PATHINFO_FILENAME);
    $extensions = ['.jpg', '.jpeg', '.png', '.webp', '.gif'];
    
    foreach($extensions as $ext) {
        $path = 'images/' . $base_name . $ext;
        if (file_exists($path)) {
            return $path . '?v=' . time();
        }
    }
    
    // Если изображение не найдено, возвращаем заглушку
    return 'https://via.placeholder.com/400x300/667eea/ffffff?text=' . urlencode(substr($product_name ?: 'Товар', 0, 20));
}
?>