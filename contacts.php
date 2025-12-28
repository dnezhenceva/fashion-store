
<section class="page-header">
    <div class="container">
        <h1 class="page-title">Контакты</h1>
        <p class="page-subtitle">Свяжитесь с нами любым удобным способом</p>
    </div>
</section>

<section class="contacts-content">
    <div class="container">
        <div class="contacts-grid">
            <div class="contact-info">
                <h2>Контактная информация</h2>
                
                <div class="contact-items">
                    <div class="contact-item">
                        <div class="contact-icon" style="background: #667eea;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Адрес магазина</h3>
                            <p>г. Москва, ул. Тверская, д. 1</p>
                            <p style="color: #7f8c8d; font-size: 14px;">Ближайшее метро: Тверская</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon" style="background: #27ae60;">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Телефоны</h3>
                            <p>+7 (999) 123-45-67</p>
                            <p>+7 (495) 765-43-21</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon" style="background: #3498db;">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Электронная почта</h3>
                            <p>info@fashionstore.ru</p>
                            <p>support@fashionstore.ru</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon" style="background: #f39c12;">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Режим работы</h3>
                            <p>Понедельник - Пятница: 9:00 - 21:00</p>
                            <p>Суббота - Воскресенье: 10:00 - 20:00</p>
                        </div>
                    </div>
                </div>
                
                <div class="social-contact">
                    <h3>Мы в социальных сетях:</h3>
                    <div class="social-links">
                        <a href="#" style="background: #4c75a3;">
                            <i class="fab fa-vk"></i> VKontakte
                        </a>
                        <a href="#" style="background: #0088cc;">
                            <i class="fab fa-telegram"></i> Telegram
                        </a>
                        <a href="#" style="background: #e4405f;">
                            <i class="fab fa-instagram"></i> Instagram
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="contact-form-section">
                <h2>Форма обратной связи</h2>
                <form id="contactForm" class="contact-form">
                    <div class="form-group">
                        <label for="contactName">Ваше имя *</label>
                        <input type="text" id="contactName" name="name" required 
                               placeholder="Введите ваше имя">
                    </div>
                    
                    <div class="form-group">
                        <label for="contactEmail">Email *</label>
                        <input type="email" id="contactEmail" name="email" required 
                               placeholder="Введите ваш email">
                    </div>
                    
                    <div class="form-group">
                        <label for="contactPhone">Телефон</label>
                        <input type="tel" id="contactPhone" name="phone" 
                               placeholder="+7 (999) 123-45-67">
                    </div>
                    
                    <div class="form-group">
                        <label for="contactSubject">Тема сообщения</label>
                        <select id="contactSubject" name="subject">
                            <option value="">Выберите тему</option>
                            <option value="order">Вопрос по заказу</option>
                            <option value="delivery">Доставка</option>
                            <option value="return">Возврат товара</option>
                            <option value="other">Другое</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="contactMessage">Сообщение *</label>
                        <textarea id="contactMessage" name="message" rows="5" required 
                                  placeholder="Опишите ваш вопрос или пожелание"></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> Отправить сообщение
                    </button>
                </form>
            </div>
        </div>
        
        <div class="map-section">
            <h2 style="text-align: center; margin: 50px 0 30px; color: #2c3e50;">Мы на карте</h2>
            <div style="background: #f8f9fa; border-radius: 10px; padding: 30px; text-align: center;">
                <i class="fas fa-map-marked-alt" style="font-size: 48px; color: #667eea; margin-bottom: 20px;"></i>
                <h3 style="color: #2c3e50; margin-bottom: 10px;">Адрес магазина</h3>
                <p style="color: #5d6d7e; margin-bottom: 20px;">г. Москва, ул. Тверская, д. 1</p>
                <p style="color: #7f8c8d; font-size: 14px;">Карта будет здесь в реальном проекте</p>
            </div>
        </div>
    </div>
</section>

<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    alert('Сообщение отправлено! Мы свяжемся с вами в ближайшее время.');
    
    this.reset();
});
</script>