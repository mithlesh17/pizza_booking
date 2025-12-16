<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = 'Provide a valid email and password (min 6 chars).';
    } else {
        if (find_user_by_email($email)) {
            $error = 'Email already registered.';
        } else {
            $uid = create_user($email, $password, 'user');
            $_SESSION['user_id'] = $uid;
            $_SESSION['email'] = $email;
            $_SESSION['role'] = 'user';
            header('Location: /');
            exit;
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Register</title>
<style>
body { font-family: Arial; text-align: center; padding: 50px; overflow-x: hidden; }
body::before { content: ""; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: -1; background: url('https://images.unsplash.com/photo-1513104890138-7c749659a591?q=80&w=1920&auto=format&fit=crop') no-repeat center center fixed; background-size: cover; filter: blur(15px); transform: scale(1.1); }
h1 { color: #ff3300; }
form { background: #fff5e6; padding: 30px; border-radius: 10px; display: inline-block; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
label { display: block; margin: 10px 0 5px; text-align: left; color: #ff6600; font-weight: bold; }
input { padding: 10px; border-radius: 5px; border: 1px solid #ff6600; width: 250px; }
button { margin-top: 20px; padding: 10px 20px; background-color: #ff3300; color: white; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
button:hover { background-color: #ff6600; }
a { color: #ff3300; text-decoration: none; }
a:hover { text-decoration: underline; }
.error { color: red; background: #ffebeb; padding: 10px; border-radius: 5px; display: inline-block; margin-bottom: 10px; }
</style>
</head>
<body>
<h1>Register</h1>
<?php if ($error): ?><div class="error"><?php echo esc($error); ?></div><?php endif; ?>
<form method="post">
    <label>Email: <input name="email" type="email" required></label>
    <label>Password: <input name="password" type="password" required></label>
    <button type="submit">Register</button>
</form>
<p><a href="/login.php">Have an account? Login</a></p>
</body>
</html>
