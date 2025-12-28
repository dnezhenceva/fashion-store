<?php
include 'config.php';

if (!isLoggedIn()) {
    header('Location: index.php?page=login');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $message = trim($_POST['message'] ?? '');
    
    if (empty($message)) {
        $error = 'Пожалуйста, введите ваше сообщение';
    } elseif (strlen($message) < 10) {
        $error = 'Сообщение должно содержать не менее 10 символов';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO feedback (user_id, message) VALUES (?, ?)");
            $stmt->execute([$_SESSION['user_id'], $message]);
            $success = 'Ваше сообщение успешно отправлено!';
            
            $_POST['message'] = '';
        } catch(Exception $e) {
            $error = 'Ошибка при отправке сообщения: ' . $e->getMessage();
        }
    }
}
try {
    $stmt = $pdo->prepare("SELECT * FROM feedback WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $messages = $stmt->fetchAll();
} catch(Exception $e) {
    $messages = [];
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Обратная связь - Fashion Store</title>
    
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
            max-width: 1000px;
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
        
        /* Обратная связь */
        .feedback-section {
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
        
        .feedback-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        
        .feedback-form-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .feedback-form h2 {
            color: #2c3e50;
            margin-bottom: 25px;
            font-size: 24px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #2c3e50;
            font-weight: bold;
            font-size: 16px;
        }
        
        .form-group textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #ecf0f1;
            border-radius: 10px;
            font-size: 16px;
            min-height: 150px;
            resize: vertical;
            transition: all 0.3s;
        }
        
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        
        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.3);
        }
        
        .messages-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .messages-container h2 {
            color: #2c3e50;
            margin-bottom: 25px;
            font-size: 24px;
        }
        
        .messages-list {
            max-height: 500px;
            overflow-y: auto;
        }
        
        .message-item {
            padding: 20px;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .message-item:last-child {
            border-bottom: none;
        }
        
        .message-text {
            color: #5d6d7e;
            margin-bottom: 10px;
            line-height: 1.6;
        }
        
        .message-date {
            color: #95a5a6;
            font-size: 14px;
            text-align: right;
        }
        
        .empty-messages {
            text-align: center;
            padding: 40px 20px;
            color: #7f8c8d;
        }
        
        .empty-messages i {
            font-size: 48px;
            margin-bottom: 20px;
            color: #bdc3c7;
        }
        
        .auth-message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
        }
        
        .error-message {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }
        
        .success-message {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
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
        
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #34495e;
            color: #95a5a6;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .feedback-container {
                grid-template-columns: 1fr;
            }
            
            .messages-list {
                max-height: 300px;
            }
        }
    </style>
</head>
<body>
    <!-- Шапка -->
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
    <section class="feedback-section">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Обратная связь</h1>
                <p class="page-subtitle">Мы всегда рады вашим отзывам и предложениям</p>
            </div>
            
            <div class="feedback-container">
                <div class="feedback-form-container">
                    <?php if($error): ?>
                        <div class="auth-message error-message">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($success): ?>
                        <div class="auth-message success-message">
                            <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" class="feedback-form">
                        <h2>Отправить сообщение</h2>
                        
                        <div class="form-group">
                            <label for="feedbackMessage">
                                <i class="fas fa-comment"></i> Ваше сообщение
                            </label>
                            <textarea id="feedbackMessage" name="message" 
                                      placeholder="Опишите вашу проблему, предложение или оставьте отзыв о нашем магазине..."
                                      required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-paper-plane"></i> Отправить сообщение
                        </button>
                    </form>
                </div>
                <div class="messages-container">
                    <h2><i class="fas fa-history"></i> История сообщений</h2>
                    
                    <div class="messages-list">
                        <?php if (count($messages) > 0): ?>
                            <?php foreach($messages as $message): ?>
                                <div class="message-item">
                                    <div class="message-text">
                                        <?php echo htmlspecialchars($message['message']); ?>
                                    </div>
                                    <div class="message-date">
                                        <i class="far fa-clock"></i> <?php echo date('d.m.Y H:i', strtotime($message['created_at'])); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-messages">
                                <i class="far fa-comments"></i>
                                <h3>Пока нет сообщений</h3>
                                <p>Вы еще не отправляли сообщений. Напишите нам первым!</p>
                            </div>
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