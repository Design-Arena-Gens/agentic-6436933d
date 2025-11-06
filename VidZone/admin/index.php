<?php
require_once __DIR__ . '/common/config.php';
require_admin();

$counts = [
  'users' => fetch_one("SELECT COUNT(*) c FROM users")['c'] ?? 0,
  'channels' => fetch_one("SELECT COUNT(*) c FROM channels")['c'] ?? 0,
  'videos' => fetch_one("SELECT COUNT(*) c FROM videos")['c'] ?? 0,
  'comments' => fetch_one("SELECT COUNT(*) c FROM comments")['c'] ?? 0,
  'subs' => fetch_one("SELECT COUNT(*) c FROM subscriptions")['c'] ?? 0,
];
?>
<?php include __DIR__ . '/common/header.php'; ?>
<h1 class="text-2xl font-semibold mb-6">Dashboard</h1>
<div class="grid grid-cols-2 md:grid-cols-5 gap-4">
  <div class="p-4 bg-gray-900 border border-gray-800 rounded-lg"><div class="text-sm text-gray-400">Users</div><div class="text-2xl font-bold"><?php echo (int)$counts['users']; ?></div></div>
  <div class="p-4 bg-gray-900 border border-gray-800 rounded-lg"><div class="text-sm text-gray-400">Channels</div><div class="text-2xl font-bold"><?php echo (int)$counts['channels']; ?></div></div>
  <div class="p-4 bg-gray-900 border border-gray-800 rounded-lg"><div class="text-sm text-gray-400">Videos</div><div class="text-2xl font-bold"><?php echo (int)$counts['videos']; ?></div></div>
  <div class="p-4 bg-gray-900 border border-gray-800 rounded-lg"><div class="text-sm text-gray-400">Comments</div><div class="text-2xl font-bold"><?php echo (int)$counts['comments']; ?></div></div>
  <div class="p-4 bg-gray-900 border border-gray-800 rounded-lg"><div class="text-sm text-gray-400">Subscriptions</div><div class="text-2xl font-bold"><?php echo (int)$counts['subs']; ?></div></div>
</div>
<?php include __DIR__ . '/common/footer.php'; ?>