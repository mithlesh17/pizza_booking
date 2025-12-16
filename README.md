# Pizza Booking (Minimal Prototype)

This is a minimal PHP prototype demonstrating an online pizza booking system with per-user data hiding (users only see their own orders). Admins can see all orders.

Files of interest (in `app/`):
- `db.php` — PDO connection helpers; reads DB credentials from environment variables so credentials are not exposed to users.
- `index.php` — menu & order forms (requires login to order).
- `register.php`, `login.php`, `logout.php` — authentication.
- `create_order.php` — order creation endpoint (server-side enforces user id).
- `my_orders.php` — shows only the logged-in user's orders.
- `admin_orders.php` — admin-only view of all orders.
- `schema.sql` — SQL to create the `users` and `orders` tables.

How per-user data hiding is enforced
- The server uses `$_SESSION['user_id']` to identify the logged-in user.
- Queries like `get_orders_for_user($user_id)` use a `WHERE user_id = ?` clause so users can only fetch their own rows.
- No database details or raw query results are exposed to users. Errors are logged server-side.

Quick local run (no Docker needed):
1. Create a MySQL database and run `app/schema.sql`.
2. Set environment variables (example):
```bash
export DB_HOST=127.0.0.1
export DB_NAME=pizza_store
export DB_USER=root
export DB_PASS=yourpassword
```
3. From the project root start PHP built-in server:
```bash
php -S 0.0.0.0:8000 -t app
```
4. Open `http://localhost:8000/` in your browser.

Create an admin user (example):
- Use the `users` table and insert a row with `role='admin'`. Always set a secure password hash via `password_hash()`.

Next steps I can implement for you
- Add Docker compose service integration using existing `docker-compose.yml` and MySQL container.
- Add CSRF protection and input validation improvements.
- Add order status updates and an admin panel to change statuses.
