<?php
require_once __DIR__ . '/common/header.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $current = $_POST['current_password'] ?? '';
  $new = $_POST['new_password'] ?? '';
  $confirm = $_POST['confirm_password'] ?? '';
  if ($new !== '' && $new === $confirm) {
    $user = fetch_one("SELECT * FROM users WHERE id=?", 'i', [(int)current_user()['id']]);
    if ($user && password_verify($current, $user['password_hash'])) {
      $hash = password_hash($new, PASSWORD_DEFAULT);
      if (exec_stmt("UPDATE users SET password_hash=? WHERE id=?", 'si', [$hash, (int)$user['id']])) {
        set_flash('success', 'Password updated.');
        redirect('settings.php');
      } else {
        set_flash('error', 'Failed to update password.');
      }
    } else {
      set_flash('error', 'Current password is incorrect.');
    }
  } else {
    set_flash('error', 'Passwords do not match or are empty.');
  }
}
?>
<div class="max-w-md mx-auto">
  <h1 class="text-2xl font-semibold mb-6">Settings</h1>
  <form method="post" class="space-y-4">
    <div>
      <label class="block text-sm mb-1">Current password</label>
      <input type="password" name="current_password" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2" />
    </div>
    <div>
      <label class="block text-sm mb-1">New password</label>
      <input type="password" name="new_password" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2" />
    </div>
    <div>
      <label class="block text-sm mb-1">Confirm new password</label>
      <input type="password" name="confirm_password" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2" />
    </div>
    <button class="px-4 py-2 rounded-md bg-rose-600 hover:bg-rose-500">Update password</button>
  </form>
</div>
<?php require_once __DIR__ . '/common/footer.php'; ?>
