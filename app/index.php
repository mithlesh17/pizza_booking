<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/db.php';

// Matrix Pricing: Price depends on both Pizza Type AND Size
$menu = [
    'Margherita' => [
        'Regular' => 109,
        'Medium' => 245,
        'Large' => 455
    ],
    'Pepperoni' => [
        'Regular' => 249,
        'Medium' => 449,
        'Large' => 699
    ],
    'Veggie' => [
        'Regular' => 239,
        'Medium' => 419,
        'Large' => 629
    ],
    'Peppy Paneer' => [
        'Regular' => 265,
        'Medium' => 419,
        'Large' => 705
    ],
    'Farmhouse' => [
        'Regular' => 265,
        'Medium' => 469,
        'Large' => 705
    ]
];

// Available sizes (keys from the first item)
$sizes = array_keys(reset($menu));

$servername = "db";
$username = "root";
$password = "rootpass";
$dbname = "pizza_store";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = $_POST['customer_name'] ?? '';
    $pizza_choice = $_POST['pizza'] ?? '';
    $size = $_POST['size'] ?? 'Medium';
    
    // Check if valid pizza and size
    if (!isset($menu[$pizza_choice]) || !isset($menu[$pizza_choice][$size])) {
        $pizza_choice = '';
        $price = 0;
    } else {
        $price = $menu[$pizza_choice][$size];
    }
    
    $quantity = $_POST['quantity'] ?? 1;
    $address = $_POST['address'] ?? '';
    $phone = $_POST['phone'] ?? '';
    
    $total_price = $price * $quantity;

    if ($pizza_choice && $price > 0 && !empty($customer_name) && !empty($address) && !empty($phone)) {
        $user_id = is_logged_in() ? $_SESSION['user_id'] : null;
        $stmt = $conn->prepare("INSERT INTO orders (customer_name, pizza, size, quantity, address, phone, price, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssissdi", $customer_name, $pizza_choice, $size, $quantity, $address, $phone, $total_price, $user_id);
        $stmt->execute();
        $message = "🍕 Order placed successfully!";
    } else {
        $message = "❌ Please fill out all fields.";
    }
}

$results = $conn->query("SELECT * FROM orders ORDER BY order_time DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Online Pizza Booking</title>
<style>
body { font-family: Arial; text-align: center; padding: 20px; overflow-x: hidden; }
body::before { content: ""; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: -1; background: url('https://images.unsplash.com/photo-1513104890138-7c749659a591?q=80&w=1920&auto=format&fit=crop') no-repeat center center fixed; background-size: cover; filter: blur(15px); transform: scale(1.1); }
h1 { color: #ff3300; margin-top: 50px; font-size: 60px; font-weight: bold; text-shadow: 2px 2px 0px white; } 
form { background: rgba(255, 245, 230, 0.5); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); padding: 40px; border-radius: 10px; display: inline-block; margin-bottom: 20px; width: 600px; max-width: 90%; text-align: left; border: 1px solid rgba(255,255,255,0.3); box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
input, select { padding: 15px; margin: 8px; border-radius: 5px; border: 1px solid #ff6600; width: 90%; font-size: 16px; }
button { padding: 15px 20px; background-color: #ff3300; color: white; border: none; border-radius: 5px; cursor: pointer; width: 95%; margin-top: 15px; font-size: 18px; }
button:hover { background-color: #ff6600; }
.message { color: green; font-weight: bold; margin-bottom: 20px; background: rgba(255,255,255,0.8); padding: 10px; border-radius: 5px; display: inline-block;}
table { margin: auto; border-collapse: collapse; background-color: white; width: 80%; }
th, td { border: 1px solid #ff6600; padding: 12px; }
th { background: #ff3300; color: white; }
tr:nth-child(even) { background-color: #ffe6cc; } 
nav { position: absolute; top: 20px; right: 20px; font-weight: bold; }
nav a { font-size: 20px; color: #ff3300; background-color: white; padding: 10px 20px; border-radius: 20px; margin-left: 10px; text-decoration: none; border: 2px solid #ff3300; display: inline-block; transition: all 0.3s; }
nav a:hover { background-color: #ff3300; color: white; text-decoration: none; }
.price-display { font-size: 1.4em; font-weight: bold; color: #ff3300; margin: 15px 0; display: block; text-align: center; }

</style>
<script>
// Pass PHP menu data to JS
const menuData = <?= json_encode($menu) ?>;

function updatePrice() {
    const pizza = document.getElementById('pizza').value;
    const size = document.getElementById('size').value;
    const qty = document.getElementById('qty').value;
    
    if (menuData[pizza] && menuData[pizza][size]) {
        const unitPrice = menuData[pizza][size];
        const total = unitPrice * qty;
        document.getElementById('price-val').innerText = unitPrice;
        document.getElementById('total-val').innerText = total;
    } else {
        document.getElementById('price-val').innerText = '--';
        document.getElementById('total-val').innerText = '--';
    }
}
window.onload = updatePrice;
</script>
</head>
<body>

<nav>
<?php if (is_logged_in()): ?>
    <span style="color:#ff3300; font-weight:bold; margin-right:10px;">Hello, <?= esc($_SESSION['email']) ?></span>
    <a href="my_orders.php">My Orders</a>
    <?php if (is_admin()): ?><a href="admin_orders.php">Admin</a><?php endif; ?>
    <a href="logout.php">Logout</a>
<?php else: ?>
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
<?php endif; ?>
</nav>

<h1>🍕 Online Pizza Booking 🍕</h1>

<?php if($message): ?>
<div class="message"><?= $message ?></div>
<?php endif; ?>

<form method="POST">
    <h3 style="text-align:center">Place Your Order</h3>
    
    <label>Select Pizza:</label><br>
    <select name="pizza" id="pizza" onchange="updatePrice()" required>
        <?php foreach ($menu as $name => $sizes_data): ?>
            <option value="<?= esc($name) ?>"><?= esc($name) ?></option>
        <?php endforeach; ?>
    </select><br>

    <label>Size:</label><br>
    <select name="size" id="size" onchange="updatePrice()">
        <?php foreach ($sizes as $s): ?>
            <option value="<?= esc($s) ?>" <?= $s === 'Medium' ? 'selected' : '' ?>><?= esc($s) ?></option>
        <?php endforeach; ?>
    </select><br>

    <label>Quantity:</label><br>
    <input type="number" name="quantity" id="qty" value="1" min="1" oninput="updatePrice()"><br>
    
    <div class="price-display">
        Price: ₹<span id="price-val">--</span> <br>
        <span style="font-size:0.8em; color: black;">Total: ₹<span id="total-val">--</span></span>
    </div>

    <input type="text" name="customer_name" placeholder="Your Name" required value="<?= is_logged_in() ? esc($_SESSION['email']) : '' ?>"><br>
    <input type="text" name="address" placeholder="Address" required><br>
    <input type="text" name="phone" placeholder="Phone" required><br>
    
    <button type="submit">Order Now</button>
</form>

<script>
// Initialize price on load
updatePrice();
</script>

<h2>Orders Received</h2>
<table>
<tr>
<th>Name</th><th>Pizza</th><th>Size</th><th>Qty</th><th>Price</th><th>Address</th><th>Phone</th><th>Time</th>
</tr>
<?php while($row = $results->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['customer_name'] ?? '') ?></td>
<td><?= htmlspecialchars($row['pizza'] ?? '') ?></td>
<td><?= $row['size'] ?? '' ?></td>
<td><?= $row['quantity'] ?></td>
<td><?= $row['price'] ?? '' ?></td>
<td><?= htmlspecialchars($row['address'] ?? '') ?></td>
<td><?= htmlspecialchars($row['phone'] ?? '') ?></td>
<td><?= $row['order_time'] ?? '' ?></td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>

