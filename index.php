<?php
/**
 * SecureAuth Pro - Main Entry Point
 * Enhanced landing page with interactive features and better UX
 */

require_once 'config.php';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

// Get some basic stats for the landing page
try {
    $pdo = getDBConnection();
    $userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
} catch (Exception $e) {
    $userCount = 0; // Fallback if database not set up yet
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureAuth Pro | Advanced Authentication System - Meet Savani</title>
    <meta name="description" content="Enterprise-grade secure authentication system with advanced protection features">
    <meta name="keywords" content="authentication, security, PHP, login, registration, CSRF protection, password hashing">
    <link rel="stylesheet" href="css/basic_style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#EC823A">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="SecureAuth Pro">
    <style>
        /* Enhanced Index Page Styles */
        .hero-section {
            background: linear-gradient(135deg, #E8E4E1 0%, #F9C49A 30%, #EC823A 70%, #7C3C21 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            animation: slideBackground 20s linear infinite;
        }

        @keyframes slideBackground {
            0% { transform: translateX(0) translateY(0); }
            100% { transform: translateX(-10px) translateY(-10px); }
        }

        .hero-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .hero-content {
            color: white;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 8px 16px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 24px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 24px;
            background: linear-gradient(135deg, #fff, #F9C49A);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-description {
            font-size: 1.25rem;
            line-height: 1.6;
            margin-bottom: 32px;
            color: rgba(255, 255, 255, 0.9);
        }

        .hero-stats {
            display: flex;
            gap: 32px;
            margin-bottom: 40px;
        }

        .stat {
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #F9C49A;
        }

        .stat-label {
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.8);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .cta-buttons {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .cta-btn {
            padding: 14px 28px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .cta-primary {
            background: rgba(255, 255, 255, 0.9);
            color: #7C3C21;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .cta-primary:hover {
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .cta-secondary {
            background: transparent;
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .cta-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .hero-visual {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .security-shield {
            width: 300px;
            height: 300px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .shield-ring {
            position: absolute;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            animation: rotate 20s linear infinite;
        }

        .shield-ring:nth-child(1) {
            width: 100%;
            height: 100%;
            border-color: rgba(249, 196, 154, 0.3);
        }

        .shield-ring:nth-child(2) {
            width: 80%;
            height: 80%;
            border-color: rgba(236, 130, 58, 0.4);
            animation-duration: 15s;
            animation-direction: reverse;
        }

        .shield-ring:nth-child(3) {
            width: 60%;
            height: 60%;
            border-color: rgba(255, 255, 255, 0.5);
            animation-duration: 10s;
        }

        .shield-center {
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            z-index: 10;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Features Preview */
        .features-preview {
            padding: 80px 0;
            background: rgba(255, 255, 255, 0.95);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(124, 60, 33, 0.1);
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            border-color: #EC823A;
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(124, 60, 33, 0.15);
        }

        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 20px;
            display: block;
        }

        .feature-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #7C3C21;
            margin-bottom: 12px;
        }

        .feature-description {
            color: #666;
            line-height: 1.6;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-container {
                grid-template-columns: 1fr;
                gap: 40px;
                text-align: center;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .hero-stats {
                justify-content: center;
            }

            .cta-buttons {
                justify-content: center;
            }

            .security-shield {
                width: 200px;
                height: 200px;
            }

            .shield-center {
                width: 80px;
                height: 80px;
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-badge">
                    <span>🛡️</span>
                    <span>Practice 13 - Advanced Security</span>
                </div>
                <h1 class="hero-title">
                    Enterprise-Grade<br>
                    Authentication System
                </h1>
                <p class="hero-description">
                    Experience military-grade security with advanced features including password hashing, 
                    CSRF protection, SQL injection prevention, and real-time validation.
                </p>
                <div class="hero-stats">
                    <div class="stat">
                        <div class="stat-number"><?php echo number_format($userCount); ?>+</div>
                        <div class="stat-label">Registered Users</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">99.9%</div>
                        <div class="stat-label">Security Rating</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Protection</div>
                    </div>
                </div>
                <div class="cta-buttons">
                    <a href="handle_auth.php" class="cta-btn cta-primary">
                        <span>🚀</span>
                        <span>Get Started</span>
                    </a>
                    <a href="landing.html" class="cta-btn cta-secondary">
                        <span>📖</span>
                        <span>Learn More</span>
                    </a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="security-shield">
                    <div class="shield-ring"></div>
                    <div class="shield-ring"></div>
                    <div class="shield-ring"></div>
                    <div class="shield-center">🛡️</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Preview -->
    <section class="features-preview">
        <div class="features-grid">
            <div class="feature-card">
                <span class="feature-icon">🔐</span>
                <h3 class="feature-title">Password Hashing</h3>
                <p class="feature-description">
                    Advanced bcrypt hashing with salt for maximum password security and protection against rainbow table attacks.
                </p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">🛡️</span>
                <h3 class="feature-title">CSRF Protection</h3>
                <p class="feature-description">
                    Built-in Cross-Site Request Forgery protection with secure token validation for all forms.
                </p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">🚫</span>
                <h3 class="feature-title">SQL Injection Prevention</h3>
                <p class="feature-description">
                    PDO prepared statements and parameter binding ensure complete protection against SQL injection attacks.
                </p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">⚡</span>
                <h3 class="feature-title">Real-Time Validation</h3>
                <p class="feature-description">
                    Instant client-side validation with server-side verification for the best user experience.
                </p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">🔒</span>
                <h3 class="feature-title">Account Lockout</h3>
                <p class="feature-description">
                    Automatic account protection with smart lockout mechanisms after failed login attempts.
                </p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">📱</span>
                <h3 class="feature-title">Responsive Design</h3>
                <p class="feature-description">
                    Beautiful, modern interface that works perfectly on all devices and screen sizes.
                </p>
            </div>
        </div>
    </section>
    
    <!-- JavaScript for enhanced interactivity -->
    <script src="js/basic_script.js"></script>
</body>
</html>