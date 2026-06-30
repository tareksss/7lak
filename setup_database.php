<?php
declare(strict_types=1);

/**
 * One-time: creates database + tables from database/schema.sql (MySQL/MariaDB).
 * Security: only http://127.0.0.1 or ::1 — delete this file after setup on a public server.
 */
$config = require __DIR__ . '/config/config.php';

$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$isCli = PHP_SAPI === 'cli' || PHP_SAPI === 'phpdbg';
if (!$isCli && $ip !== '127.0.0.1' && $ip !== '::1') {
    header('HTTP/1.1 403 Forbidden');
    echo 'Forbidden: open this script only from localhost (127.0.0.1). On a remote server, import database/schema.sql via phpMyAdmin instead.';
    exit;
}

header('Content-Type: text/html; charset=utf-8');

$d = $config['db'];
$mysqli = mysqli_init();
if (!$mysqli) {
    die('mysqli_init failed');
}
$mysqli->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
if (!@$mysqli->real_connect($d['host'], $d['user'], $d['pass'], '', (int) $d['port'])) {
    die('MySQL connection failed: ' . htmlspecialchars(mysqli_connect_error(), ENT_QUOTES, 'UTF-8') . '<br>Check config/config.php (user/password) and that MySQL is running in XAMPP.');
}
$mysqli->set_charset('utf8mb4');

$dbName = $d['name'];
$dbEsc = '`' . str_replace('`', '``', $dbName) . '`';
if (!$mysqli->query('CREATE DATABASE IF NOT EXISTS ' . $dbEsc . ' CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci')) {
    $mysqli->close();
    die('Could not create database: ' . htmlspecialchars($mysqli->error, ENT_QUOTES, 'UTF-8'));
}
if (!$mysqli->select_db($dbName)) {
    $mysqli->close();
    die('Could not select database: ' . htmlspecialchars($mysqli->error, ENT_QUOTES, 'UTF-8'));
}

$needsSchema = true;
$res = $mysqli->query("SHOW TABLES LIKE 'users'");
if ($res && $res->num_rows > 0) {
    $needsSchema = false;
}
if ($res) {
    $res->free();
}

if ($needsSchema) {
    $sqlPath = __DIR__ . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'schema.sql';
    $sql = file_get_contents($sqlPath);
    if ($sql === false) {
        $mysqli->close();
        die('Could not read: ' . htmlspecialchars($sqlPath, ENT_QUOTES, 'UTF-8'));
    }

    if (!$mysqli->multi_query($sql)) {
        $mysqli->close();
        die('Error running schema: ' . htmlspecialchars($mysqli->error, ENT_QUOTES, 'UTF-8'));
    }

    do {
        if ($res = $mysqli->store_result()) {
            $res->free();
        }
    } while ($mysqli->next_result());

    if ($mysqli->errno) {
        $err = $mysqli->error;
        $mysqli->close();
        die('Error after schema: ' . htmlspecialchars($err, ENT_QUOTES, 'UTF-8'));
    }
}
$mysqli->close();

// Uploads folder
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

// Admin user (same as install.php)
require_once __DIR__ . '/includes/bootstrap.php';

try {
    $pdo = db();
} catch (Throwable $e) {
    echo '<p>Schema ran, but PDO could not connect: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
    exit;
}

$email = 'admin@7lak.local';
$pass = 'Admin@7lak2025';
$hash = password_hash($pass, PASSWORD_DEFAULT);

$check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$check->execute([$email]);
if ($check->fetch()) {
    echo '<p><strong>Database ready.</strong> Admin already exists: ' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '</p>';
} else {
    $ins = $pdo->prepare('INSERT INTO users (email, password_hash, name, role) VALUES (?,?,?,?)');
    $ins->execute([$email, $hash, 'Administrator', 'admin']);
    echo '<p><strong>Database ready.</strong> Admin created: ' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . ' / ' . htmlspecialchars($pass, ENT_QUOTES, 'UTF-8') . '</p>';
}

echo '<p><a href="index.php">Open site</a> — ثم احذف أو احمِ ملف setup_database.php في الإنتاج.</p>';
