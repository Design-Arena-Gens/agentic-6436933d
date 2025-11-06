<?php
require_once __DIR__ . '/common/config.php';

if (is_admin()) {
  header('Location: index.php');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $identity = trim($_POST['identity'] ?? '');
  $password = $_POST['password'] ?? '';
  $user = fetch_one("SELECT * FROM users WHERE (username=? OR email=?) AND role='admin' LIMIT 1", 'ss', [$identity, $identity]);
  if ($user && password_verify($password, $user['password_hash'])) {
    login_user($user);
    set_flash('success', 'Welcome, admin.');
    header('Location: index.php');
    exit;
  } else {
    set_flash('error', 'Invalid admin credentials.');
  }
}
?>
<?php include __DIR__ . '/common/header.php'; ?>
<div class="max-w-sm mx-auto">
  <h1 class="text-2xl font-semibold mb-6">Admin Login</h1>
  <form method="post" class="space-y-4">
    <div>
      <label class="block text-sm mb-1">Email or Username</label>
      <input type="text" name="identity" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2" />
    </div>
    <div>
      <label class="block text-sm mb-1">Password</label>
      <input type="password" name="password" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2" />
    </div>
    <button type="submit" class="w-full px-4 py-2 rounded-md bg-rose-600 hover:bg-rose-500">Login</button>
  </form>
</div>
<?php include __DIR__ . '/common/footer.php'; ?>