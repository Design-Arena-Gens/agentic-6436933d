<?php
require_once __DIR__ . '/common/config.php';

$messages = [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Create database if not exists
    if (!$mysqli->query("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
        $errors[] = 'Failed creating database: ' . $mysqli->error;
    } else {
        $messages[] = 'Database created or already exists.';
        // Select DB
        if (!$mysqli->select_db(DB_NAME)) {
            $errors[] = 'Failed selecting database: ' . $mysqli->error;
        }
    }

    if (empty($errors)) {
        $schema = [];
        $schema[] = "CREATE TABLE IF NOT EXISTS users (\n            id INT AUTO_INCREMENT PRIMARY KEY,\n            username VARCHAR(50) NOT NULL UNIQUE,\n            email VARCHAR(190) NOT NULL UNIQUE,\n            password_hash VARCHAR(255) NOT NULL,\n            display_name VARCHAR(100) NOT NULL,\n            avatar VARCHAR(255) DEFAULT NULL,\n            bio TEXT DEFAULT NULL,\n            role ENUM('user','admin') NOT NULL DEFAULT 'user',\n            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP\n        ) ENGINE=InnoDB";

        $schema[] = "CREATE TABLE IF NOT EXISTS channels (\n            id INT AUTO_INCREMENT PRIMARY KEY,\n            user_id INT NOT NULL,\n            name VARCHAR(100) NOT NULL,\n            description TEXT DEFAULT NULL,\n            banner VARCHAR(255) DEFAULT NULL,\n            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,\n            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE\n        ) ENGINE=InnoDB";

        $schema[] = "CREATE TABLE IF NOT EXISTS videos (\n            id INT AUTO_INCREMENT PRIMARY KEY,\n            user_id INT NOT NULL,\n            channel_id INT DEFAULT NULL,\n            title VARCHAR(200) NOT NULL,\n            description TEXT DEFAULT NULL,\n            file_path VARCHAR(255) NOT NULL,\n            thumbnail_path VARCHAR(255) DEFAULT NULL,\n            views INT NOT NULL DEFAULT 0,\n            duration INT DEFAULT NULL,\n            privacy ENUM('public','unlisted','private') DEFAULT 'public',\n            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,\n            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,\n            FOREIGN KEY (channel_id) REFERENCES channels(id) ON DELETE SET NULL\n        ) ENGINE=InnoDB";

        $schema[] = "CREATE TABLE IF NOT EXISTS comments (\n            id INT AUTO_INCREMENT PRIMARY KEY,\n            video_id INT NOT NULL,\n            user_id INT NOT NULL,\n            parent_id INT DEFAULT NULL,\n            content TEXT NOT NULL,\n            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,\n            FOREIGN KEY (video_id) REFERENCES videos(id) ON DELETE CASCADE,\n            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,\n            FOREIGN KEY (parent_id) REFERENCES comments(id) ON DELETE CASCADE\n        ) ENGINE=InnoDB";

        $schema[] = "CREATE TABLE IF NOT EXISTS subscriptions (\n            id INT AUTO_INCREMENT PRIMARY KEY,\n            subscriber_id INT NOT NULL,\n            channel_id INT NOT NULL,\n            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,\n            UNIQUE KEY uniq_sub (subscriber_id, channel_id),\n            FOREIGN KEY (subscriber_id) REFERENCES users(id) ON DELETE CASCADE,\n            FOREIGN KEY (channel_id) REFERENCES channels(id) ON DELETE CASCADE\n        ) ENGINE=InnoDB";

        $schema[] = "CREATE TABLE IF NOT EXISTS notifications (\n            id INT AUTO_INCREMENT PRIMARY KEY,\n            user_id INT NOT NULL,\n            type VARCHAR(50) NOT NULL,\n            message VARCHAR(255) NOT NULL,\n            link VARCHAR(255) DEFAULT NULL,\n            is_read TINYINT(1) NOT NULL DEFAULT 0,\n            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,\n            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE\n        ) ENGINE=InnoDB";

        $schema[] = "CREATE TABLE IF NOT EXISTS ads (\n            id INT AUTO_INCREMENT PRIMARY KEY,\n            title VARCHAR(150) NOT NULL,\n            content_html TEXT NOT NULL,\n            is_active TINYINT(1) NOT NULL DEFAULT 1,\n            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP\n        ) ENGINE=InnoDB";

        $schema[] = "CREATE TABLE IF NOT EXISTS likes (\n            id INT AUTO_INCREMENT PRIMARY KEY,\n            user_id INT NOT NULL,\n            video_id INT NOT NULL,\n            is_like TINYINT(1) NOT NULL DEFAULT 1,\n            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,\n            UNIQUE KEY uniq_like (user_id, video_id),\n            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,\n            FOREIGN KEY (video_id) REFERENCES videos(id) ON DELETE CASCADE\n        ) ENGINE=InnoDB";

        foreach ($schema as $sql) {
            if (!db()->query($sql)) {
                $errors[] = 'Schema error: ' . db()->error;
                break;
            }
        }

        if (empty($errors)) {
            // Seed admin user if missing
            $admin = fetch_one("SELECT id FROM users WHERE username = ?", 's', ['admin']);
            if (!$admin) {
                $hash = password_hash('admin123', PASSWORD_DEFAULT);
                $ok = exec_stmt("INSERT INTO users (username, email, password_hash, display_name, role) VALUES (?,?,?,?, 'admin')", 'ssss', ['admin', 'admin@example.com', $hash, 'Administrator']);
                if ($ok) {
                    $adminId = last_insert_id();
                    exec_stmt("INSERT INTO channels (user_id, name, description) VALUES (?,?,?)", 'iss', [$adminId, 'Admin Channel', 'Official admin channel']);
                    $messages[] = 'Created default admin (admin/admin123). Change the password after login.';
                } else {
                    $errors[] = 'Failed creating admin user: ' . db()->error;
                }
            }
            $messages[] = 'Installation complete.';
        }
    }
}
?>
<?php include __DIR__ . '/common/header.php'; ?>
<div class="max-w-xl mx-auto">
  <h1 class="text-2xl font-semibold mb-4">Install VidZone</h1>
  <p class="text-sm text-gray-400 mb-6">This will create the database schema on <span class="font-mono">127.0.0.1</span> with database <span class="font-mono">vidzone_db</span>.</p>
  <?php if (!empty($messages)): ?>
    <div class="space-y-2 mb-4">
      <?php foreach ($messages as $m): ?>
        <div class="px-4 py-3 rounded-md bg-emerald-900 border border-emerald-700 text-emerald-100 text-sm"><?php echo sanitize($m); ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <?php if (!empty($errors)): ?>
    <div class="space-y-2 mb-4">
      <?php foreach ($errors as $e): ?>
        <div class="px-4 py-3 rounded-md bg-rose-900 border border-rose-700 text-rose-100 text-sm"><?php echo sanitize($e); ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <form method="post">
    <button type="submit" class="w-full px-4 py-3 rounded-md bg-rose-600 hover:bg-rose-500">Run Installation</button>
  </form>
  <div class="mt-4 text-xs text-gray-400">
    <p>After installation, proceed to <a class="text-rose-400 hover:underline" href="login.php">Login</a> or <a class="text-rose-400 hover:underline" href="home.php">Home</a>.</p>
  </div>
</div>
<?php include __DIR__ . '/common/footer.php'; ?>
