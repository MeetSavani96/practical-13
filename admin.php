<?php
/**
 * Simple Admin Panel - Practice 13
 * View contact form submissions and basic system stats
 * Note: In a real application, this would have proper admin authentication
 */

require_once 'config.php';

// Simple password protection for demo purposes
session_start();
$admin_password = 'admin123'; // In production, this should be hashed and stored securely

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_password'])) {
    if ($_POST['admin_password'] === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $error = 'Invalid password';
    }
}

if (!isset($_SESSION['admin_logged_in'])) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Access - SecureAuth Pro</title>
        <style>
            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #E8E4E1 0%, #F9C49A 50%, #E8E4E1 100%);
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                margin: 0;
            }
            .admin-login {
                background: white;
                padding: 40px;
                border-radius: 15px;
                box-shadow: 0 15px 35px rgba(124, 60, 33, 0.1);
                text-align: center;
                max-width: 400px;
                width: 100%;
            }
            .admin-login h2 {
                color: #7C3C21;
                margin-bottom: 20px;
            }
            .admin-login input {
                width: 100%;
                padding: 15px;
                margin: 10px 0;
                border: 2px solid #F9C49A;
                border-radius: 8px;
                font-size: 16px;
                box-sizing: border-box;
            }
            .admin-login button {
                background: linear-gradient(135deg, #EC823A, #F9C49A);
                color: white;
                padding: 15px 30px;
                border: none;
                border-radius: 8px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                width: 100%;
            }
            .error {
                color: #991b1b;
                margin-top: 10px;
            }
            .demo-note {
                background: #fef3c7;
                padding: 15px;
                border-radius: 8px;
                margin-bottom: 20px;
                border-left: 4px solid #f59e0b;
                text-align: left;
                font-size: 14px;
            }
        </style>
    </head>
    <body>
        <div class="admin-login">
            <h2>🔒 Admin Access</h2>
            <div class="demo-note">
                <strong>Demo Notice:</strong> This is a simple admin panel for demonstration purposes. 
                Password: <code>admin123</code>
            </div>
            <form method="POST">
                <input type="password" name="admin_password" placeholder="Enter admin password" required>
                <button type="submit">Access Admin Panel</button>
            </form>
            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            <p><a href="landing.html" style="color: #EC823A; text-decoration: none;">← Back to Home</a></p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Admin is logged in, show the admin panel
try {
    $pdo = getDBConnection();
    
    // Get user count
    $userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    
    // Get recent login attempts from logs if file exists
    $recentLogins = [];
    if (file_exists('logs/security.log')) {
        $logLines = file('logs/security.log', FILE_IGNORE_NEW_LINES);
        $recentLogins = array_slice(array_reverse($logLines), 0, 10);
    }
    
    // Get contact submissions if file exists
    $contactSubmissions = '';
    if (file_exists('feedback/contacts.txt')) {
        $contactSubmissions = file_get_contents('feedback/contacts.txt');
    }
    
} catch (Exception $e) {
    $error = "Error loading admin data: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - SecureAuth Pro</title>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #E8E4E1 0%, #F9C49A 50%, #E8E4E1 100%);
            margin: 0;
            padding: 20px;
            color: #7C3C21;
        }
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .admin-header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(124, 60, 33, 0.1);
            margin-bottom: 30px;
            text-align: center;
        }
        .admin-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(124, 60, 33, 0.1);
            margin-bottom: 30px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: linear-gradient(135deg, #EC823A, #F9C49A);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-number {
            font-size: 2em;
            font-weight: bold;
        }
        .log-entry {
            background: #f8f9fa;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            border-left: 4px solid #EC823A;
            font-family: monospace;
            font-size: 12px;
        }
        .contact-submission {
            background: #f8f9fa;
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            border-left: 4px solid #EC823A;
            white-space: pre-wrap;
            font-size: 14px;
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>🛡️ SecureAuth Pro - Admin Panel</h1>
            <p>System overview and management dashboard</p>
            <a href="?logout=1" class="logout-btn">Logout</a>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="admin-section">
                <h2>❌ Error</h2>
                <p><?php echo htmlspecialchars($error); ?></p>
            </div>
        <?php endif; ?>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $userCount ?? 0; ?></div>
                <div>Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($recentLogins); ?></div>
                <div>Recent Log Entries</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo file_exists('feedback/contacts.txt') ? substr_count($contactSubmissions, '--- Contact Form Submission ---') : 0; ?></div>
                <div>Contact Submissions</div>
            </div>
        </div>
        
        <div class="admin-section">
            <h2>📋 Recent Security Logs</h2>
            <?php if (empty($recentLogins)): ?>
                <p>No security logs found.</p>
            <?php else: ?>
                <?php foreach ($recentLogins as $log): ?>
                    <div class="log-entry"><?php echo htmlspecialchars($log); ?></div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="admin-section">
            <h2>📧 Contact Form Submissions</h2>
            <?php if (empty($contactSubmissions)): ?>
                <p>No contact form submissions yet.</p>
            <?php else: ?>
                <div class="contact-submission"><?php echo htmlspecialchars($contactSubmissions); ?></div>
            <?php endif; ?>
        </div>
        
        <div class="admin-section">
            <h2>ℹ️ System Information</h2>
            <ul>
                <li><strong>PHP Version:</strong> <?php echo PHP_VERSION; ?></li>
                <li><strong>Server Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></li>
                <li><strong>Database:</strong> MySQL (<?php echo DB_NAME; ?>)</li>
                <li><strong>Log Files:</strong> 
                    <?php echo file_exists('logs/security.log') ? '✅ Security logs active' : '❌ No security logs'; ?>
                </li>
            </ul>
        </div>
        
        <div class="admin-section">
            <p><a href="landing.html" style="color: #EC823A; text-decoration: none;">← Back to Home</a></p>
        </div>
    </div>
</body>
</html>

<?php
// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}
?>
