<?php
require_once __DIR__ . '/common/header.php';

$cid = (int)($_GET['id'] ?? 0);
$channel = fetch_one("SELECT c.*, u.username FROM channels c JOIN users u ON c.user_id=u.id WHERE c.id = ?", 'i', [$cid]);
if (!$channel) {
  echo '<div class="text-gray-400">Channel not found.</div>';
  require_once __DIR__ . '/common/footer.php';
  exit;
}

// Subscribe/unsubscribe
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_logged_in()) {
  if (isset($_POST['subscribe'])) {
    exec_stmt("INSERT IGNORE INTO subscriptions (subscriber_id, channel_id) VALUES (?,?)", 'ii', [(int)current_user()['id'], $cid]);
  } elseif (isset($_POST['unsubscribe'])) {
    exec_stmt("DELETE FROM subscriptions WHERE subscriber_id=? AND channel_id=?", 'ii', [(int)current_user()['id'], $cid]);
  }
  redirect('channel.php?id=' . $cid);
}

$isSub = false;
if (is_logged_in()) {
  $isSub = (bool)fetch_one("SELECT id FROM subscriptions WHERE subscriber_id=? AND channel_id=?", 'ii', [(int)current_user()['id'], $cid]);
}
$subCountRow = fetch_one("SELECT COUNT(*) cnt FROM subscriptions WHERE channel_id=?", 'i', [$cid]);
$subCount = (int)($subCountRow['cnt'] ?? 0);

$videos = fetch_all("SELECT * FROM videos WHERE channel_id = ? ORDER BY created_at DESC", 'i', [$cid]);
?>
<div class="flex items-start justify-between gap-6">
  <div>
    <h1 class="text-2xl font-semibold"><?php echo sanitize($channel['name']); ?></h1>
    <div class="text-sm text-gray-400">@<?php echo sanitize($channel['username']); ?> ? <?php echo $subCount; ?> subscribers</div>
    <p class="mt-3 text-gray-300"><?php echo nl2br(sanitize($channel['description'])); ?></p>
  </div>
  <div>
    <?php if (is_logged_in() && (int)current_user()['id'] !== (int)$channel['user_id']): ?>
      <form method="post">
        <?php if ($isSub): ?>
          <button name="unsubscribe" class="px-4 py-2 rounded-md border border-gray-700 hover:bg-gray-800">Subscribed</button>
        <?php else: ?>
          <button name="subscribe" class="px-4 py-2 rounded-md bg-rose-600 hover:bg-rose-500">Subscribe</button>
        <?php endif; ?>
      </form>
    <?php endif; ?>
  </div>
</div>

<h2 class="font-semibold mt-8 mb-4">Videos</h2>
<?php if (empty($videos)): ?>
  <div class="text-gray-400">No videos yet.</div>
<?php else: ?>
  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
    <?php foreach ($videos as $v): ?>
      <a href="watch.php?id=<?php echo (int)$v['id']; ?>" class="block group">
        <div class="aspect-video bg-gray-900 rounded-lg overflow-hidden border border-gray-800">
          <?php if (!empty($v['thumbnail_path'])): ?>
            <img src="<?php echo sanitize(to_web_path($v['thumbnail_path'])); ?>" class="w-full h-full object-cover group-hover:opacity-90" />
          <?php else: ?>
            <div class="w-full h-full flex items-center justify-center text-gray-600"><i class="fa-regular fa-image text-2xl"></i></div>
          <?php endif; ?>
        </div>
        <div class="mt-2 text-sm">
          <div class="font-medium line-clamp-2 group-hover:text-gray-200"><?php echo sanitize($v['title']); ?></div>
          <div class="text-xs text-gray-500 mt-1"><?php echo (int)$v['views']; ?> views</div>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php require_once __DIR__ . '/common/footer.php'; ?>
