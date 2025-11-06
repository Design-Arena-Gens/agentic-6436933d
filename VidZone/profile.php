<?php
require_once __DIR__ . '/common/header.php';
require_login();

$user = fetch_one("SELECT * FROM users WHERE id = ?", 'i', [(int)current_user()['id']]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $display = trim($_POST['display_name'] ?? '');
  $bio = trim($_POST['bio'] ?? '');
  $ok = exec_stmt("UPDATE users SET display_name=?, bio=? WHERE id=?", 'ssi', [$display ?: $user['username'], $bio, (int)$user['id']]);
  if ($ok) {
    // Refresh session user
    $u = fetch_one("SELECT * FROM users WHERE id=?", 'i', [(int)$user['id']]);
    login_user($u);
    set_flash('success', 'Profile updated.');
    redirect('profile.php');
  } else {
    set_flash('error', 'Failed to update profile.');
  }
}
?>
<div class="max-w-xl mx-auto">
  <h1 class="text-2xl font-semibold mb-6">Your profile</h1>
  <form method="post" class="space-y-4">
    <div>
      <label class="block text-sm mb-1">Display name</label>
      <input type="text" name="display_name" value="<?php echo sanitize($user['display_name']); ?>" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2" />
    </div>
    <div>
      <label class="block text-sm mb-1">Bio</label>
      <textarea name="bio" rows="4" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2"><?php echo sanitize($user['bio']); ?></textarea>
    </div>
    <button class="px-4 py-2 rounded-md bg-rose-600 hover:bg-rose-500">Save changes</button>
  </form>
</div>
<?php require_once __DIR__ . '/common/footer.php'; ?>
