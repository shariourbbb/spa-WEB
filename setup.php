<?php
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = trim($_POST['db_host'] ?? 'localhost');
    $user = trim($_POST['db_user'] ?? 'root');
    $pass = $_POST['db_pass'] ?? '';
    $dbname = trim($_POST['db_name'] ?? 'apon_spa');
    $adminUser = trim($_POST['admin_user'] ?? 'admin');
    $adminPass = $_POST['admin_pass'] ?? '';
    $adminName = trim($_POST['admin_name'] ?? 'Administrator');
    $adminEmail = trim($_POST['admin_email'] ?? 'admin@aponspa.com');

    try {
        // Create connection
        $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

        // Create database
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$dbname`");

        // Create tables
        $schema = file_get_contents(__DIR__ . '/database/schema.sql');
        // Remove CREATE DATABASE and USE statements
        $schema = preg_replace('/CREATE DATABASE.*?;/i', '', $schema);
        $schema = preg_replace('/USE .*?;/i', '', $schema);
        
        // Execute statements one by one
        $statements = array_filter(array_map('trim', explode(';', $schema)));
        foreach ($statements as $stmt) {
            // Remove comment lines from the statement
            $stmt = preg_replace('/^\s*--.*$/m', '', $stmt);
            $stmt = preg_replace('/^\/\*.*?\*\//ms', '', $stmt);
            $stmt = trim($stmt);
            if (!empty($stmt)) {
                try {
                    $pdo->exec($stmt);
                } catch (PDOException $e) {
                    // Skip duplicate errors
                    if (strpos($e->getMessage(), 'already exists') === false) {
                        // Skip silently
                    }
                }
            }
        }

        // Update config
        $configContent = "<?php\n";
        $configContent .= "define('DB_HOST', '$host');\n";
        $configContent .= "define('DB_NAME', '$dbname');\n";
        $configContent .= "define('DB_USER', '$user');\n";
        $configContent .= "define('DB_PASS', '" . addslashes($pass) . "');\n\n";
        $configContent .= file_get_contents(__DIR__ . '/config/database.php');
        // Remove old defines if they exist in the rest
        $configContent = preg_replace("/define\('DB_HOST'.*?\n/", '', $configContent);
        $configContent = preg_replace("/define\('DB_NAME'.*?\n/", '', $configContent);
        $configContent = preg_replace("/define\('DB_USER'.*?\n/", '', $configContent);
        $configContent = preg_replace("/define\('DB_PASS'.*?\n/", '', $configContent);

        // Update default admin password
        $hash = password_hash($adminPass, PASSWORD_DEFAULT);
        $pdo->exec("UPDATE admin_users SET username='$adminUser', password='$hash', full_name='" . addslashes($adminName) . "', email='" . addslashes($adminEmail) . "' WHERE id=1");

        // Remove default password from schema insertion
        $pdo->exec("DELETE FROM admin_users WHERE id != 1");

        $message = "Setup completed successfully! You can now login at <a href='admin/login.php' style='color:var(--gold);font-weight:bold;'>Admin Panel</a>";
    } catch (PDOException $e) {
        $error = "Database Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - Apon Luxury Spa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root { --gold: #c8a852; --dark-bg: #1a2e1a; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #1a2e1a, #0f1f0f); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .setup-card { background: white; border-radius: 12px; padding: 40px; max-width: 550px; width: 100%; box-shadow: 0 10px 40px rgba(0,0,0,0.3); }
        .setup-header { text-align: center; margin-bottom: 30px; }
        .setup-header i { font-size: 2.5rem; color: var(--gold); margin-bottom: 10px; display: block; }
        .setup-header h1 { font-size: 1.3rem; color: var(--dark-bg); }
        .setup-header p { color: #999; font-size: 0.85rem; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-weight: 600; font-size: 0.85rem; margin-bottom: 5px; color: #333; }
        .form-group input { width: 100%; padding: 10px 14px; border: 2px solid #e0e0e0; border-radius: 6px; font-family: inherit; font-size: 0.9rem; }
        .form-group input:focus { outline: none; border-color: var(--gold); }
        .section-title { font-size: 0.85rem; color: var(--gold); font-weight: 600; margin: 20px 0 10px; letter-spacing: 1px; text-transform: uppercase; border-top: 1px solid #eee; padding-top: 15px; }
        .btn { display: block; width: 100%; padding: 12px; background: linear-gradient(135deg, var(--gold), #b08d3a); color: var(--dark-bg); border: none; border-radius: 50px; font-weight: 700; font-size: 0.95rem; cursor: pointer; margin-top: 20px; text-transform: uppercase; letter-spacing: 1px; }
        .btn:hover { background: linear-gradient(135deg, #d4b86a, var(--gold)); transform: translateY(-1px); }
        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 0.85rem; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .alert a { font-weight: bold; }
    </style>
</head>
<body>
    <div class="setup-card">
        <div class="setup-header">
            <i class="fas fa-spa"></i>
            <h1>APON LUXURY SPA</h1>
            <p>Quick Setup Wizard</p>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="section-title"><i class="fas fa-database"></i> Database Settings</div>
            <div class="form-group">
                <label>Database Host</label>
                <input type="text" name="db_host" value="localhost" required>
            </div>
            <div class="form-group">
                <label>Database Username</label>
                <input type="text" name="db_user" value="root" required>
            </div>
            <div class="form-group">
                <label>Database Password</label>
                <input type="password" name="db_pass" value="" placeholder="Leave empty if no password">
            </div>
            <div class="form-group">
                <label>Database Name</label>
                <input type="text" name="db_name" value="apon_spa" required>
            </div>

            <div class="section-title"><i class="fas fa-user-shield"></i> Admin Account</div>
            <div class="form-group">
                <label>Admin Username</label>
                <input type="text" name="admin_user" value="admin" required>
            </div>
            <div class="form-group">
                <label>Admin Password</label>
                <input type="password" name="admin_pass" required placeholder="Enter a strong password">
            </div>
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="admin_name" value="Administrator" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="admin_email" value="admin@aponspa.com" required>
            </div>

            <button type="submit" class="btn"><i class="fas fa-rocket"></i> INSTALL & SETUP</button>
        </form>
    </div>
</body>
</html>
