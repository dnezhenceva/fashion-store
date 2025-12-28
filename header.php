<header class="header">
    <div class="container">
        <nav class="navbar">
            <!-- Логотип -->
            <div class="logo">
                <a href="index.php">
                    <i class="fas fa-tshirt"></i>
                    <span>Fashion Store</span>
                </a>
            </div>

            <!-- Навигация -->
            <ul class="nav-menu">
                <li><a href="index.php?page=home" class="<?php echo ($page == 'home') ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> Главная
                </a></li>
                <li><a href="index.php?page=shop" class="<?php echo ($page == 'shop') ? 'active' : ''; ?>">
                    <i class="fas fa-store"></i> Магазин
                </a></li>
                <li><a href="index.php?page=about" class="<?php echo ($page == 'about') ? 'active' : ''; ?>">
                    <i class="fas fa-info-circle"></i> О нас
                </a></li>
                <li><a href="index.php?page=contacts" class="<?php echo ($page == 'contacts') ? 'active' : ''; ?>">
                    <i class="fas fa-address-book"></i> Контакты
                </a></li>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="wishlist.php">
                        <i class="fas fa-heart"></i> Избранное
                    </a></li>
                    <li><a href="feedback.php">
                        <i class="fas fa-comment"></i> Обратная связь
                    </a></li>
                <?php endif; ?>
            </ul>

            <!-- Авторизация -->
            <div class="auth-section">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="user-info">
                        <span class="username">Привет, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                        <a href="logout.php" class="logout-link">
                            <i class="fas fa-sign-out-alt"></i> Выйти
                        </a>
                    </div>
                <?php else: ?>
                    <div class="auth-buttons">
                        <button onclick="showLoginModal()" class="auth-btn login-btn">
                            <i class="fas fa-sign-in-alt"></i> Войти
                        </button>
                        <button onclick="showRegisterModal()" class="auth-btn register-btn">
                            <i class="fas fa-user-plus"></i> Регистрация
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</header>

<style>
/* Стили для кнопок авторизации в header.php */
.auth-section {
    display: flex;
    align-items: center;
    gap: 15px;
}

.auth-buttons {
    display: flex;
    gap: 10px;
}

.auth-btn {
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: bold;
    font-size: 14px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
    text-decoration: none;
    border: 2px solid;
}

.login-btn {
    background: transparent;
    color: #34495e;
    border-color: #ecf0f1;
}

.login-btn:hover {
    border-color: #667eea;
    color: #667eea;
    transform: translateY(-2px);
}

.register-btn {
    background: #667eea;
    color: white;
    border-color: #667eea;
}

.register-btn:hover {
    background: #5a67d8;
    border-color: #5a67d8;
    transform: translateY(-2px);
}

.user-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.username {
    font-weight: 600;
    color: #2c3e50;
}

.logout-link {
    color: #e74c3c;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 5px;
}

.logout-link:hover {
    text-decoration: underline;
}
</style>