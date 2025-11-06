<?php
require_once __DIR__ . '/common/header.php';
require_login();

if (isset($_GET['mark_read'])) {
  exec_stmt("UPDATE notifications SET is_read=1 WHERE user_id=?", 'i', [(int)current_user()['id']]);
  redirect('notifications.php');
}

$rows = fetch_all("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC", 'i', [(int)current_user()['id']]);
?>
<div class="flex items-center justify-between mb-4">
  <h1 class="text-xl font-semibold">Notifications</h1>
  <a href="notifications.php?mark_read=1" class="text-sm text-rose-400 hover:underline">Mark all as read</a>
</div>
<?php if (empty($rows)): ?>
  <div class="text-gray-400">No notifications.</div>
<?php else: ?>
  <div class="space-y-3">
    <?php foreach ($rows as $n): ?>
      <a href="<?php echo $n['link'] ? sanitize($n['link']) : '#'; ?>" class="block p-3 rounded-md border <?php echo $n['is_read'] ? 'border-gray-800 bg-gray-900' : 'border-rose-900 bg-rose-950'; ?>">
        <div class="text-sm"><?php echo sanitize($n['message']); ?></div>
        <div class="text-xs text-gray-500 mt-1"><?php echo sanitize($n['created_at']); ?></div>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php require_once __DIR__ . '/common/footer.php'; ?>
