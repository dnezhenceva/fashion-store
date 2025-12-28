
document.addEventListener('DOMContentLoaded', function() {
    initSlider();
    initAuth();
    initShop();
    initWishlist();
    initFeedback();
    initMobileMenu();
});

function initSlider() {
    const slides = document.querySelectorAll('.slide');
    let currentSlide = 0;
    
    if (slides.length === 0) return;
    
    function showSlide(n) {
        slides[currentSlide].classList.remove('active');
        currentSlide = (n + slides.length) % slides.length;
        slides[currentSlide].classList.add('active');
    }
    
    setInterval(() => {
        showSlide(currentSlide + 1);
    }, 5000);
}

function initAuth() {
    const loginBtn = document.getElementById('loginBtn');
    const registerBtn = document.getElementById('registerBtn');
    const loginModal = document.getElementById('loginModal');
    const registerModal = document.getElementById('registerModal');
    const closeBtns = document.querySelectorAll('.close');
    
    if (loginBtn) {
        loginBtn.addEventListener('click', () => {
            loginModal.style.display = 'block';
        });
    }
    
    if (registerBtn) {
        registerBtn.addEventListener('click', () => {
            registerModal.style.display = 'block';
        });
    }
    
    closeBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            loginModal.style.display = 'none';
            registerModal.style.display = 'none';
        });
    });
    
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch('includes/auth.php?action=login', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    document.getElementById('loginError').textContent = data.message;
                }
            });
        });
    }
    
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch('includes/auth.php?action=register', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Регистрация успешна! Теперь вы можете войти.');
                    registerModal.style.display = 'none';
                } else {
                    document.getElementById('registerError').textContent = data.message;
                }
            });
        });
    }
}

function initShop() {
    const viewToggleBtns = document.querySelectorAll('.view-toggle button');
    const productsContainer = document.getElementById('productsContainer');
    
    viewToggleBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            viewToggleBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const viewType = this.dataset.view;
            productsContainer.className = viewType + '-view';
        });
    });
    
    document.querySelectorAll('.view-details').forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.dataset.productId;
            window.location.href = `index.php?page=product&id=${productId}`;
        });
    });
}

function initWishlist() {
    const wishlistToggle = document.getElementById('wishlist-toggle');
    const wishlistPanel = document.getElementById('wishlistPanel');
    const closePanelBtns = document.querySelectorAll('.close-panel');
    
    if (wishlistToggle && wishlistPanel) {
        wishlistToggle.addEventListener('click', (e) => {
            e.preventDefault();
            wishlistPanel.classList.toggle('active');
            loadWishlist();
        });
    }
    
    closePanelBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.side-panel').classList.remove('active');
        });
    });
    
    function loadWishlist() {
        fetch('includes/wishlist.php?action=get')
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('wishlistContent');
                if (data.length > 0) {
                    container.innerHTML = data.map(item => `
                        <div class="wishlist-item">
                            <h4>${item.name}</h4>
                            <p>Цена: ${item.price} руб.</p>
                            <button onclick="removeFromWishlist(${item.id})">Удалить</button>
                        </div>
                    `).join('');
                } else {
                    container.innerHTML = '<p>Список покупок пуст</p>';
                }
            });
    }
}

function initFeedback() {
    const feedbackToggle = document.getElementById('feedback-toggle');
    const feedbackPanel = document.getElementById('feedbackPanel');
    const feedbackForm = document.getElementById('feedbackForm');
    
    if (feedbackToggle && feedbackPanel) {
        feedbackToggle.addEventListener('click', (e) => {
            e.preventDefault();
            feedbackPanel.classList.toggle('active');
            loadFeedback();
        });
    }
    
    if (feedbackForm) {
        feedbackForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch('includes/feedback.php?action=send', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.reset();
                    loadFeedback();
                }
            });
        });
    }
    
    function loadFeedback() {
        fetch('includes/feedback.php?action=get')
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('feedbackMessages');
                if (data.length > 0) {
                    container.innerHTML = data.map(msg => `
                        <div class="feedback-message">
                            <p>${msg.message}</p>
                            <small>${msg.created_at}</small>
                        </div>
                    `).join('');
                }
            });
    }
}

function initMobileMenu() {
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            hamburger.classList.toggle('active');
        });
    }
}

function removeFromWishlist(itemId) {
    fetch('includes/wishlist.php?action=remove', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ itemId: itemId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadWishlist();
        }
    });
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

function addToWishlist(productId) {
    fetch('includes/wishlist.php?action=add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ productId: productId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Товар добавлен в список покупок!');
        }
    });
}