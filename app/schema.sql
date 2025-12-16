-- Minimal schema for pizza booking demo
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT DEFAULT NULL,
  customer_name VARCHAR(100),
  pizza VARCHAR(200) NOT NULL,
  size VARCHAR(20) DEFAULT 'Medium',
  quantity INT NOT NULL DEFAULT 1,
  address VARCHAR(255),
  phone VARCHAR(50),
  price DECIMAL(10,2),
  status VARCHAR(50) NOT NULL DEFAULT 'placed',
  order_time DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Example admin user (change password/hash in production)
-- INSERT INTO users (email, password_hash, role, created_at) VALUES ('admin@example.com', '<hash>', 'admin', NOW());
