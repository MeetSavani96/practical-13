<?php
/**
 * Database Test Page - SecureAuth Pro
 * Test database connection and setup
 */

require_once 'config.php';

echo "<h1>🔧 SecureAuth Pro - Database Test</h1>";
echo "<style>
    body { font-family: 'Inter', sans-serif; margin: 40px; background: #f5f5f5; }
    .success { color: #28a745; background: #d4f5d4; padding: 15px; border-radius: 8px; margin: 10px 0; }
    .error { color: #dc3545; background: #f8d7da; padding: 15px; border-radius: 8px; margin: 10px 0; }
    .info { color: #0c5460; background: #d1ecf1; padding: 15px; border-radius: 8px; margin: 10px 0; }
    pre { background: #f8f9fa; padding: 15px; border-radius: 8px; overflow-x: auto; }
    .btn { background: #EC823A; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px 5px 10px 0; }
    .btn:hover { background: #d67326; }
</style>";

try {
    echo "<div class='info'>🔍 Testing database connection...</div>";
    
    // Test database connection
    $pdo = getDBConnection();
    $dbType = getDatabaseType();
    
    echo "<div class='success'>✅ Database connection successful!</div>";
    echo "<div class='info'>📊 Database Type: <strong>" . strtoupper($dbType) . "</strong></div>";
    
    if ($dbType === 'sqlite') {
        echo "<div class='info'>📁 SQLite Database Path: <code>" . SQLITE_DB_PATH . "</code></div>";
    } else {
        echo "<div class='info'>🏠 MySQL Host: <code>" . DB_HOST . "</code></div>";
        echo "<div class='info'>🗃️ Database Name: <code>" . DB_NAME . "</code></div>";
    }
    
    // Initialize database
    echo "<div class='info'>🔧 Initializing database tables...</div>";
    initializeDatabase();
    echo "<div class='success'>✅ Database tables created successfully!</div>";
    
    // Test table structure
    echo "<div class='info'>📋 Checking users table structure...</div>";
    
    if ($dbType === 'sqlite') {
        $stmt = $pdo->query("PRAGMA table_info(users)");
        $columns = $stmt->fetchAll();
    } else {
        $stmt = $pdo->query("DESCRIBE users");
        $columns = $stmt->fetchAll();
    }
    
    if ($columns) {
        echo "<div class='success'>✅ Users table structure:</div>";
        echo "<pre>";
        foreach ($columns as $column) {
            if ($dbType === 'sqlite') {
                echo "Column: {$column['name']}, Type: {$column['type']}, Not Null: {$column['notnull']}\n";
            } else {
                echo "Field: {$column['Field']}, Type: {$column['Type']}, Null: {$column['Null']}, Key: {$column['Key']}\n";
            }
        }
        echo "</pre>";
    }
    
    // Count existing users
    $userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    echo "<div class='info'>👥 Current user count: <strong>{$userCount}</strong></div>";
    
    // Test data insertion (create a test user if none exist)
    if ($userCount == 0) {
        echo "<div class='info'>➕ Creating test admin user...</div>";
        
        $testPassword = 'Admin123!';
        $hashedPassword = password_hash($testPassword, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, full_name) VALUES (?, ?, ?, ?)");
        $stmt->execute(['admin', 'admin@secureauth.pro', $hashedPassword, 'Administrator']);
        
        echo "<div class='success'>✅ Test admin user created!<br>";
        echo "Username: <code>admin</code><br>";
        echo "Password: <code>{$testPassword}</code></div>";
    }
    
    echo "<div class='success'>🎉 Database setup completed successfully!</div>";
    echo "<a href='index.php' class='btn'>🏠 Go to Main Page</a>";
    echo "<a href='handle_auth.php' class='btn'>🔐 Test Login</a>";
    
} catch (Exception $e) {
    echo "<div class='error'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</div>";
    
    // Provide troubleshooting information
    echo "<div class='info'>🔧 <strong>Troubleshooting:</strong><br>";
    echo "1. If using MAMP, make sure it's running and MySQL is started<br>";
    echo "2. Check that the database configuration in config.php is correct<br>";
    echo "3. Ensure PHP has PDO and required database extensions<br>";
    echo "4. The system will automatically fallback to SQLite if MySQL is unavailable</div>";
    
    // Show PHP extensions
    echo "<div class='info'>📦 <strong>Available PHP Database Extensions:</strong><br>";
    $extensions = ['pdo', 'pdo_mysql', 'pdo_sqlite', 'mysqli'];
    foreach ($extensions as $ext) {
        $status = extension_loaded($ext) ? '✅' : '❌';
        echo "{$status} {$ext}<br>";
    }
    echo "</div>";
}

echo "<hr><div class='info'>🕒 Test completed at: " . date('Y-m-d H:i:s') . "</div>";
?>
