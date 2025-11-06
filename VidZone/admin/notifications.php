<?php
require_once __DIR__ . '/common/config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user_id = (int)($_POST['user_id'] ?? 0);
  $message = trim($_POST['message'] ?? '');
  $link = trim($_POST['link'] ?? '');
  if ($user_id > 0 && $message !== '') {
    exec_stmt("INSERT INTO notifications (user_id, type, message, link) VALUES (?,?,?,?)", 'isss', [$user_id, 'admin', $message, $link ?: null]);
    set_flash('success', 'Notification sent.');
    header('Location: notifications.php');
    exit;
  } else {
    set_flash('error', 'User and message are required.');
  }
}

$users = fetch_all("SELECT id, username FROM users ORDER BY username ASC");
$rows = fetch_all("SELECT n.*, u.username FROM notifications n JOIN users u ON n.user_id=u.id ORDER BY n.created_at DESC LIMIT 200");
?>
<?php include __DIR__ . '/common/header.php'; ?>
<h1 class="text-2xl font-semibold mb-4">Notifications</h1>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <div>
    <h2 class="font-semibold mb-2">Send notification</h2>
    <form method="post" class="space-y-3">
      <div>
        <label class="block text-sm mb-1">User</label>
        <select name="user_id" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2">
          <option value="">Select a user</option>
          <?php foreach ($users as $u): ?>
            <option value="<?php echo (int)$u['id']; ?>"><?php echo sanitize($u['username']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-sm mb-1">Message</label>
        <input type="text" name="message" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2" />
      </div>
      <div>
        <label class="block text-sm mb-1">Link (optional)</label>
        <input type="text" name="link" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2" />
      </div>
      <button class="px-4 py-2 rounded-md bg-rose-600 hover:bg-rose-500">Send</button>
    </form>
  </div>
  <div>
    <h2 class="font-semibold mb-2">Recent notifications</h2>
    <div class="space-y-3">
      <?php foreach ($rows as $n): ?>
        <div class="p-3 bg-gray-900 border border-gray-800 rounded-lg">
          <div class="text-sm"><span class="text-gray-400"><?php echo sanitize($n['username']); ?>:</span> <?php echo sanitize($n['message']); ?></div>
          <div class="text-xs text-gray-500 mt-1"><?php echo sanitize($n['created_at']); ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php include __DIR__ . '/common/footer.php'; ?>