<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/db.php';

require_login();
$orders = get_orders_for_user($_SESSION['user_id']);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>My Orders</title>
<style>
body { font-family: Arial; text-align: center; padding: 20px; overflow-x: hidden; }
body::before { content: ""; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: -1; background: url('https://images.unsplash.com/photo-1513104890138-7c749659a591?q=80&w=1920&auto=format&fit=crop') no-repeat center center fixed; background-size: cover; filter: blur(15px); transform: scale(1.1); }
h1 { color: #ff3300; font-size: 50px; text-shadow: 2px 2px 0px white; margin-bottom: 20px; }
.container { background: rgba(255, 245, 230, 0.9); backdrop-filter: blur(10px); padding: 40px; border-radius: 15px; display: inline-block; width: 80%; max-width: 1000px; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
table { width: 100%; margin: auto; border-collapse: collapse; background-color: white; border-radius: 10px; overflow: hidden; }
th, td { border: 1px solid #ffcc99; padding: 15px; text-align: center; font-size: 18px; }
th { background: #ff3300; color: white; }
tr:nth-child(even) { background-color: #ffe6cc; } 
tr:hover { background-color: #ffd699; transition: 0.3s; }
.btn { display: inline-block; padding: 10px 20px; background-color: #ff3300; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; margin-bottom: 20px; }
.btn:hover { background-color: #cc2900; }
.no-orders { font-size: 20px; color: #666; padding: 20px; }
</style>
</head>
<body>

<div class="container">
    <h1>🍕 My Orders 🍕</h1>
    <p><a href="/" class="btn">← Back to Menu</a></p>

    <?php if (empty($orders)): ?>
        <p class="no-orders">No orders yet. Hungry?</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Order ID</th><th>Pizza</th><th>Size</th><th>Qty</th><th>Price</th><th>Status</th><th>Date</th></tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
            <tr>
                <td>#<?php echo esc($o['id']); ?></td>
                <td><b><?php echo esc($o['pizza']); ?></b></td>
                <td><?php echo esc($o['size']); ?></td>
                <td><?php echo esc($o['quantity']); ?></td>
                <td>₹<?php echo esc($o['price']); ?></td>
                <td style="color: <?php echo $o['status']=='Completed'?'green':'orange'; ?>">
                    <?php echo esc($o['status']); ?>
                </td>
                <td><?php echo esc($o['order_time']); ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>
