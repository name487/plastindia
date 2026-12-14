<?php
/**
 * Shared Hosting Setup Helper
 *
 * This script helps with initial setup when SSH access is not available.
 *
 * Usage:
 * 1. Upload this file to your domain root
 * 2. Visit: https://yourdomain.com/shared-hosting-setup.php
 * 3. Follow the on-screen instructions
 * 4. DELETE THIS FILE when done
 *
 * ⚠️ IMPORTANT: Delete this file immediately after setup!
 */

// Security check - prevent abuse
$allowed_ips = ['*']; // Allow all for initial setup, restrict later
$client_ip = $_SERVER['REMOTE_ADDR'] ?? '';

if (!in_array($client_ip, $allowed_ips) && !in_array('*', $allowed_ips)) {
    die("Access denied for IP: $client_ip");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greenmedia - Shared Hosting Setup</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 100%;
            padding: 40px;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        .task {
            margin-bottom: 20px;
            padding: 20px;
            border-left: 4px solid #667eea;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .task h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .task-button {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 10px;
            transition: background 0.3s;
        }
        .task-button:hover {
            background: #764ba2;
        }
        .task-button:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .status {
            margin-top: 10px;
            padding: 10px;
            border-radius: 5px;
            font-size: 13px;
        }
        .status.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .status.warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .warning-box {
            background: #fff3cd;
            border: 2px solid #ffc107;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .warning-box strong {
            display: block;
            margin-bottom: 5px;
        }
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Greenmedia Setup Helper</h1>

        <div class="warning-box">
            <strong>⚠️ IMPORTANT:</strong>
            Delete this file immediately after setup is complete!
        </div>

        <?php
        $action = $_GET['action'] ?? '';
        $result = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action) {
            try {
                require_once __DIR__ . '/vendor/autoload.php';
                $app = require_once __DIR__ . '/bootstrap/app.php';
                $kernel = $app->make('Illuminate\Contracts\Console\Kernel');

                switch ($action) {
                    case 'migrate':
                        ob_start();
                        $status = $kernel->call('migrate', ['--force' => true]);
                        $output = ob_get_clean();
                        $result = ['status' => 'success', 'message' => 'Database migrations completed successfully!', 'output' => $output];
                        break;

                    case 'seed':
                        ob_start();
                        $status = $kernel->call('db:seed', ['--class' => 'AdminSeeder', '--force' => true]);
                        $output = ob_get_clean();
                        $result = ['status' => 'success', 'message' => 'Admin user created! Email: admin@example.com, Password: password', 'output' => $output];
                        break;

                    case 'storage-link':
                        if (!function_exists('symlink')) {
                            throw new Exception('Symlinks not supported on this hosting. Create manually or contact your provider.');
                        }
                        ob_start();
                        $status = $kernel->call('storage:link');
                        $output = ob_get_clean();
                        $result = ['status' => 'success', 'message' => 'Storage symlink created successfully!', 'output' => $output];
                        break;

                    case 'key-generate':
                        ob_start();
                        $status = $kernel->call('key:generate');
                        $output = ob_get_clean();
                        $result = ['status' => 'success', 'message' => 'Application key generated! Check your .env file.', 'output' => $output];
                        break;

                    case 'cache-clear':
                        ob_start();
                        $kernel->call('cache:clear');
                        $kernel->call('view:clear');
                        $kernel->call('route:clear');
                        $output = ob_get_clean();
                        $result = ['status' => 'success', 'message' => 'All caches cleared successfully!', 'output' => $output];
                        break;

                    default:
                        $result = ['status' => 'error', 'message' => 'Unknown action'];
                }
            } catch (Exception $e) {
                $result = ['status' => 'error', 'message' => $e->getMessage()];
            }
        }
        ?>

        <div class="task">
            <h3>1️⃣ Generate Application Key</h3>
            <p>Creates a unique encryption key for your application.</p>
            <form method="POST">
                <input type="hidden" name="action" value="key-generate">
                <button type="submit" class="task-button">Generate Key</button>
            </form>
            <?php if ($action === 'key-generate' && $result): ?>
                <div class="status <?php echo $result['status']; ?>">
                    <?php echo htmlspecialchars($result['message']); ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="task">
            <h3>2️⃣ Run Database Migrations</h3>
            <p>Creates all database tables. Make sure you've configured <code>.env</code> first!</p>
            <form method="POST">
                <input type="hidden" name="action" value="migrate">
                <button type="submit" class="task-button">Run Migrations</button>
            </form>
            <?php if ($action === 'migrate' && $result): ?>
                <div class="status <?php echo $result['status']; ?>">
                    <?php echo htmlspecialchars($result['message']); ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="task">
            <h3>3️⃣ Create Admin User</h3>
            <p>Creates default admin account. You can change password after login.</p>
            <form method="POST">
                <input type="hidden" name="action" value="seed">
                <button type="submit" class="task-button">Create Admin</button>
            </form>
            <?php if ($action === 'seed' && $result): ?>
                <div class="status <?php echo $result['status']; ?>">
                    <?php echo htmlspecialchars($result['message']); ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="task">
            <h3>4️⃣ Create Storage Symlink</h3>
            <p>Links storage folder for image uploads. Some hosts may not support this.</p>
            <form method="POST">
                <input type="hidden" name="action" value="storage-link">
                <button type="submit" class="task-button">Create Symlink</button>
            </form>
            <?php if ($action === 'storage-link' && $result): ?>
                <div class="status <?php echo $result['status']; ?>">
                    <?php echo htmlspecialchars($result['message']); ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="task">
            <h3>5️⃣ Clear Cache</h3>
            <p>Clears application cache, routes, and views.</p>
            <form method="POST">
                <input type="hidden" name="action" value="cache-clear">
                <button type="submit" class="task-button">Clear Cache</button>
            </form>
            <?php if ($action === 'cache-clear' && $result): ?>
                <div class="status <?php echo $result['status']; ?>">
                    <?php echo htmlspecialchars($result['message']); ?>
                </div>
            <?php endif; ?>
        </div>

        <div style="margin-top: 40px; padding: 20px; background: #e7f3ff; border-radius: 5px; text-align: center;">
            <strong>✅ All done?</strong><br>
            <small>Delete this file via FTP before going live!</small><br><br>
            <a href="/" style="color: #667eea; text-decoration: none; font-weight: bold;">→ Visit your site</a>
        </div>
    </div>
</body>
</html>
