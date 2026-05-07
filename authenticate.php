/* Gumite University CSS */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f5f5f5;
}

/* Logo Styles */
.logo-container {
    display: flex;
    align-items: center;
    gap: 15px;
}

/* Logo sizing - Updated */
.logo-img {
    height: 50px;
    width: auto;
    object-fit: contain;
}

/* For 60px navbar logo */
.navbar-logo {
    height: 60px;
    width: auto;
    object-fit: contain;
}

/* Logo text styles */
.logo-text h1 {
    font-size: 1.5rem;
    margin: 0;
    color: #FFD700;
}

.logo-text p {
    font-size: 0.75rem;
    margin: 0;
    color: white;
}

/* Navigation Bar */
.navbar-gumite {
    background: linear-gradient(135deg, #1a472a 0%, #0d2818 100%);
    padding: 10px 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

/* Page Title */
.page-title {
    text-align: center;
    margin: 30px 0;
    color: #1a472a;
}

.page-title h2 {
    font-size: 2rem;
    font-weight: bold;
}

.page-title p {
    color: #666;
    font-size: 1rem;
}

/* Cards */
.card-header-gumite {
    background: linear-gradient(135deg, #1a472a, #0d2818);
    color: white;
}

/* Buttons */
.btn-gumite {
    background: #1a472a;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.btn-gumite:hover {
    background: #0d2818;
    color: #FFD700;
    transform: translateY(-2px);
}

/* Login Button */
.btn-login {
    background: #1a472a;
    color: white;
    width: 100%;
    padding: 12px;
    font-weight: bold;
    border: none;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.btn-login:hover {
    background: #0d2818;
    color: #FFD700;
    transform: translateY(-2px);
}

/* Footer */
.footer {
    background: #1a472a;
    color: white;
    text-align: center;
    padding: 20px;
    margin-top: 40px;
}

.footer p {
    margin: 0;
    font-size: 0.9rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .logo-img {
        height: 35px;
    }
    
    .navbar-logo {
        height: 40px;
    }
    
    .logo-text h1 {
        font-size: 1rem;
    }
    
    .logo-text p {
        font-size: 0.6rem;
    }
    
    .page-title h2 {
        font-size: 1.5rem;
    }
}

/* Additional Utility Classes */
.text-gold {
    color: #FFD700;
}

.bg-gumite {
    background: #1a472a;
}

.border-gumite {
    border-color: #1a472a;
}