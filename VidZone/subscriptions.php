<?php
require_once __DIR__ . '/common/header.php';
require_login();

$subs = fetch_all("SELECT s.*, c.name, c.id as cid FROM subscriptions s JOIN channels c ON s.channel_id=c.id WHERE s.subscriber_id = ? ORDER BY s.created_at DESC", 'i', [(int)current_user()['id']]);
?>
<h1 class="text-xl font-semibold mb-4">Your subscriptions</h1>
<?php if (empty($subs)): ?>
  <div class="text-gray-400">You haven't subscribed to any channels yet.</div>
<?php else: ?>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php foreach ($subs as $s): ?>
      <a href="channel.php?id=<?php echo (int)$s['cid']; ?>" class="block p-4 bg-gray-900 border border-gray-800 rounded-lg hover:border-gray-700">
        <div class="font-medium"><?php echo sanitize($s['name']); ?></div>
        <div class="text-xs text-gray-500 mt-1">Subscribed on <?php echo sanitize($s['created_at']); ?></div>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php require_once __DIR__ . '/common/footer.php'; ?>
