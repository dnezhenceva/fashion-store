<?php
include 'config.php';

header('Content-Type: application/json');

if(isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();
        
        if($product) {
            echo json_encode(['success' => true, 'product' => $product]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Товар не найден']);
        }
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка базы данных']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID товара не указан']);
}
?>