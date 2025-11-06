<?php
require_once __DIR__ . '/common/header.php';

if (is_logged_in()) {
  redirect('home.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $display = trim($_POST['display_name'] ?? '');

  if ($username === '' || $email === '' || $password === '') {
    set_flash('error', 'Please fill in all required fields.');
  } else {
    $exists = fetch_one("SELECT id FROM users WHERE username = ? OR email = ?", 'ss', [$username, $email]);
    if ($exists) {
      set_flash('error', 'Username or email already taken.');
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $ok = exec_stmt("INSERT INTO users (username, email, password_hash, display_name) VALUES (?,?,?,?)", 'ssss', [$username, $email, $hash, $display ?: $username]);
      if ($ok) {
        $uid = last_insert_id();
        exec_stmt("INSERT INTO channels (user_id, name, description) VALUES (?,?,?)", 'iss', [$uid, $display ?: ($username . "'s Channel"), '']);
        $user = fetch_one("SELECT * FROM users WHERE id = ?", 'i', [$uid]);
        login_user($user);
        set_flash('success', 'Welcome to VidZone!');
        redirect('home.php');
      } else {
        set_flash('error', 'Failed to create account.');
      }
    }
  }
}
?>
<div class="max-w-sm mx-auto">
  <h1 class="text-2xl font-semibold mb-6">Create your account</h1>
  <form method="post" class="space-y-4">
    <div>
      <label class="block text-sm mb-1">Username</label>
      <input type="text" name="username" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2" />
    </div>
    <div>
      <label class="block text-sm mb-1">Email</label>
      <input type="email" name="email" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2" />
    </div>
    <div>
      <label class="block text-sm mb-1">Display name (optional)</label>
      <input type="text" name="display_name" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2" />
    </div>
    <div>
      <label class="block text-sm mb-1">Password</label>
      <input type="password" name="password" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2" />
    </div>
    <button type="submit" class="w-full px-4 py-2 rounded-md bg-rose-600 hover:bg-rose-500">Create account</button>
  </form>
  <p class="text-xs text-gray-400 mt-4">Already have an account? <a href="login.php" class="text-rose-400 hover:underline">Login</a></p>
</div>
<?php require_once __DIR__ . '/common/footer.php'; ?>
