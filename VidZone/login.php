<?php
require_once __DIR__ . '/common/header.php';

if (is_logged_in()) {
  redirect('home.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $identity = trim($_POST['identity'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($identity === '' || $password === '') {
    set_flash('error', 'Please provide email/username and password.');
  } else {
    $user = fetch_one("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1", 'ss', [$identity, $identity]);
    if ($user && password_verify($password, $user['password_hash'])) {
      login_user($user);
      set_flash('success', 'Welcome back, ' . sanitize($user['display_name'] ?: $user['username']) . '!');
      redirect('home.php');
    } else {
      set_flash('error', 'Invalid credentials.');
    }
  }
}
?>
<div class="max-w-sm mx-auto">
  <h1 class="text-2xl font-semibold mb-6">Login</h1>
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
  <p class="text-xs text-gray-400 mt-4">No account? <a href="signup.php" class="text-rose-400 hover:underline">Sign up</a></p>
  <p class="text-xs text-gray-500 mt-6">Admin: <span class="font-mono">admin / admin123</span> (after installation)</p>
</div>
<?php require_once __DIR__ . '/common/footer.php'; ?>
