<?php
/**
 * DEPLOY CONFIGURATION TOOL
 * Upload this file, visit it in your browser to configure your live settings.
 * DELETE THIS FILE AFTER SETUP.
 */

$configFile = __DIR__ . '/config/database.php';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbHost = trim($_POST['db_host'] ?? 'localhost');
    $dbName = trim($_POST['db_name'] ?? '');
    $dbUser = trim($_POST['db_user'] ?? '');
    $dbPass = $_POST['db_pass'] ?? '';
    $baseUrl = rtrim(trim($_POST['base_url'] ?? ''), '/');

    if (empty($dbName) || empty($dbUser) || empty($baseUrl)) {
        $error = 'Please fill in all required fields.';
    } else {
        $config = "<?php\n";
        $config .= "// Database Configuration - Auto-configured via deploy.php\n";
        $config .= "define('DB_HOST', " . var_export($dbHost, true) . ");\n";
        $config .= "define('DB_NAME', " . var_export($dbName, true) . ");\n";
        $config .= "define('DB_USER', " . var_export($dbUser, true) . ");\n";
        $config .= "define('DB_PASS', " . var_export($dbPass, true) . ");\n";
        $config .= "define('DB_CHARSET', 'utf8mb4');\n";
        $config .= "define('BASE_URL', " . var_export($baseUrl, true) . ");\n";
        $config .= "define('APP_NAME', 'LOMAM-MOT AIFMS');\n";
        $config .= "define('APP_VERSION', '1.0.0');\n";
        $config .= "if (!defined('PROJECT_ROOT')) {\n";
        $config .= "    define('PROJECT_ROOT', dirname(__DIR__));\n";
        $config .= "}\n";
        $config .= "define('APP_ROOT', PROJECT_ROOT);\n";
        $config .= "define('UPLOAD_DIR', PROJECT_ROOT . '/public/uploads/');\n";
        $config .= "define('BACKUP_DIR', PROJECT_ROOT . '/storage/backups/');\n";
        $config .= "define('LOG_DIR', PROJECT_ROOT . '/storage/logs/');\n";

        if (file_put_contents($configFile, $config)) {
            $success = "Configuration saved! You can now run the installer at <a href='" . $baseUrl . "/install.php'>install.php</a>";
        } else {
            $error = "Failed to write config file. Check file permissions (chmod 644).";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AIFMS - Deploy Configuration</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .card { background: #fff; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.1); padding: 40px; width: 100%; max-width: 480px; }
        h1 { color: #2E7D32; font-size: 22px; margin-bottom: 6px; }
        .subtitle { color: #666; font-size: 14px; margin-bottom: 28px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-weight: 600; color: #263238; margin-bottom: 6px; font-size: 14px; }
        input { width: 100%; padding: 10px 14px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; transition: border-color 0.2s; }
        input:focus { outline: none; border-color: #4CAF50; box-shadow: 0 0 0 3px rgba(76,175,80,0.1); }
        .hint { font-size: 12px; color: #888; margin-top: 4px; }
        button { width: 100%; padding: 12px; background: #2E7D32; color: #fff; border: none; border-radius: 6px; font-size: 16px; font-weight: 600; cursor: pointer; margin-top: 10px; transition: background 0.2s; }
        button:hover { background: #1B5E20; }
        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; }
        .alert-success { background: #e8f5e9; color: #2E7D32; border: 1px solid #c8e6c9; }
        .alert-error { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; }
        .warning { background: #fff3e0; color: #e65100; border: 1px solid #ffe0b2; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 13px; }
        .steps { background: #f5f7fa; border-radius: 8px; padding: 16px; margin-top: 24px; }
        .steps h3 { color: #263238; margin-bottom: 10px; font-size: 15px; }
        .steps ol { padding-left: 20px; font-size: 13px; color: #555; line-height: 1.8; }
        code { background: #e8f5e9; padding: 2px 6px; border-radius: 3px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>LOMAM-MOT AIFMS</h1>
        <p class="subtitle">Deployment Configuration</p>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <div class="warning">
            <strong>After configuration:</strong> Run the installer, then <strong>delete this file</strong>.
        </div>

        <form method="POST">
            <div class="form-group">
                <label>Database Host</label>
                <input type="text" name="db_host" value="<?= htmlspecialchars($_POST['db_host'] ?? 'localhost') ?>" required>
                <div class="hint">Usually <code>localhost</code> — check cPanel</div>
            </div>
            <div class="form-group">
                <label>Database Name</label>
                <input type="text" name="db_name" value="<?= htmlspecialchars($_POST['db_name'] ?? '') ?>" required placeholder="e.g., epiz_12345678_aifms">
                <div class="hint">From cPanel → MySQL Databases</div>
            </div>
            <div class="form-group">
                <label>Database Username</label>
                <input type="text" name="db_user" value="<?= htmlspecialchars($_POST['db_user'] ?? '') ?>" required placeholder="e.g., epiz_12345678_user">
                <div class="hint">From cPanel → MySQL Databases</div>
            </div>
            <div class="form-group">
                <label>Database Password</label>
                <input type="password" name="db_pass" value="" placeholder="Enter your MySQL password">
                <div class="hint">The password you set when creating the MySQL user</div>
            </div>
            <div class="form-group">
                <label>Your Website URL</label>
                <input type="url" name="base_url" value="<?= htmlspecialchars($_POST['base_url'] ?? 'https://yourdomain.infinityfree.com') ?>" required>
                <div class="hint">Must include <code>https://</code> and end with <code>/public</code> — e.g., <code>https://lomam-mot.epizy.com/public</code></div>
            </div>
            <button type="submit">Save Configuration</button>
        </form>

        <div class="steps">
            <h3>Deployment Steps</h3>
            <ol>
                <li>Upload all files to <code>htdocs/</code> via cPanel File Manager</li>
                <li>Create MySQL database + user in cPanel</li>
                <li>Fill in the form above and click Save</li>
                <li>Visit <code>yourdomain.com/install.php</code> to create tables</li>
                <li>Login at <code>yourdomain.com/public/</code></li>
                <li>Delete <code>deploy.php</code> and <code>install.php</code></li>
            </ol>
        </div>
    </div>
</body>
</html>
