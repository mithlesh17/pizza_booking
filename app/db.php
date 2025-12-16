<?php
// Database connection - keep credentials out of user views
// Uses environment variables to avoid hardcoding sensitive info.
function get_db() {
    static $pdo = null;
    if ($pdo) return $pdo;

    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $db   = getenv('DB_NAME') ?: 'pizza_store';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

    $opts = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $opts);
    } catch (Exception $e) {
        // Do not leak DB details to users; show a friendly message instead
        error_log('DB connection error: ' . $e->getMessage());
        die('Database connection error.');
    }

    return $pdo;
}

function find_user_by_email($email) {
    $pdo = get_db();
    $stmt = $pdo->prepare('SELECT id, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    return $stmt->fetch();
}

function get_orders_for_user($user_id) {
    $pdo = get_db();
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY order_time DESC');
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function get_all_orders() {
    $pdo = get_db();
    $stmt = $pdo->query('SELECT o.*, u.email as user_email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.order_time DESC');
    return $stmt->fetchAll();
}

function create_order($user_id, $pizza, $quantity) {
    $pdo = get_db();
    $stmt = $pdo->prepare('INSERT INTO orders (user_id, pizza, quantity, status, order_time) VALUES (?, ?, ?, ?, NOW())');
    $stmt->execute([$user_id, $pizza, $quantity, 'placed']);
    return $pdo->lastInsertId();
}

function create_user($email, $password, $role = 'user') {
    $pdo = get_db();
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (email, password_hash, role, created_at) VALUES (?, ?, ?, NOW())');
    $stmt->execute([$email, $hash, $role]);
    return $pdo->lastInsertId();
}
