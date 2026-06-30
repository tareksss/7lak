<?php
declare(strict_types=1);

/**
 * Run once after importing database/schema.sql via phpMyAdmin.
 * Creates uploads folder and default admin user.
 */
$config = require __DIR__ . '/config/config.php';

$uploadDir = $config['upload_dir'];
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}
$ht = $uploadDir . DIRECTORY_SEPARATOR . '.htaccess';
if (!is_file($ht)) {
    file_put_contents(
        $ht,
        "Options -Indexes\n<FilesMatch \"\\.(php|phtml|php3|php4|php5|phar)$\">\n  Require all denied\n</FilesMatch>\n"
    );
}

require __DIR__ . '/includes/bootstrap.php';

try {
    $pdo = db();
} catch (Throwable $e) {
    echo 'Database connection failed. Import database/schema.sql first and check config/config.php.<br>';
    echo htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    exit(1);
}

$email = 'admin@7lak.local';
$pass = 'Admin@7lak2025';
$hash = password_hash($pass, PASSWORD_DEFAULT);

$check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$check->execute([$email]);
if ($check->fetch()) {
    echo 'Admin already exists. Delete that user from DB to re-seed.<br>';
} else {
    $ins = $pdo->prepare('INSERT INTO users (email, password_hash, name, role) VALUES (?,?,?,?)');
    $ins->execute([$email, $hash, 'Administrator', 'admin']);
    echo 'Admin created: ' . htmlspecialchars($email) . ' / ' . htmlspecialchars($pass) . '<br>';
}

echo 'Install complete. Delete or protect install.php in production.';
