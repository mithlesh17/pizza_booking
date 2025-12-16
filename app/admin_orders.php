<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/db.php';

require_login();
if (!is_admin()) {
    http_response_code(403);
    die('Forbidden.');
}

$orders = get_all_orders();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>All Orders (Admin)</title></head>
<body>
<h1>All Orders (Admin)</h1>
<p><a href="/">Back to menu</a></p>
<?php if (empty($orders)): ?>
    <p>No orders yet.</p>
<?php else: ?>
    <table border="1" cellpadding="6">
        <tr><th>ID</th><th>User</th><th>Pizza</th><th>Qty</th><th>Status</th><th>Created</th></tr>
        <?php foreach ($orders as $o): ?>
        <tr>
            <td><?php echo esc($o['id']); ?></td>
            <td><?php echo esc($o['user_email']); ?></td>
            <td><?php echo esc($o['pizza']); ?></td>
            <td><?php echo esc($o['quantity']); ?></td>
            <td><?php echo esc($o['status']); ?></td>
            <td><?php echo esc($o['order_time']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</body>
</html>
