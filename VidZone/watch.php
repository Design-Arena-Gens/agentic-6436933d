<?php
require_once __DIR__ . '/common/header.php';

$id = (int)($_GET['id'] ?? 0);
$video = fetch_one("SELECT v.*, u.username, c.id as cid, c.name as channel_name FROM videos v JOIN users u ON v.user_id=u.id LEFT JOIN channels c ON v.channel_id=c.id WHERE v.id = ?", 'i', [$id]);
if (!$video) {
  echo '<div class="text-gray-400">Video not found.</div>';
  require_once __DIR__ . '/common/footer.php';
  exit;
}

// Increment views
exec_stmt("UPDATE videos SET views = views + 1 WHERE id = ?", 'i', [$id]);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment']) && is_logged_in()) {
  $content = trim($_POST['comment']);
  if ($content !== '') {
    exec_stmt("INSERT INTO comments (video_id, user_id, content) VALUES (?,?,?)", 'iis', [$id, (int)current_user()['id'], $content]);
    set_flash('success', 'Comment posted.');
    redirect('watch.php?id=' . $id);
  }
}

$comments = fetch_all("SELECT c.*, u.username FROM comments c JOIN users u ON c.user_id=u.id WHERE c.video_id = ? ORDER BY c.created_at DESC", 'i', [$id]);
?>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <div class="lg:col-span-2">
    <div class="aspect-video bg-black rounded-lg overflow-hidden border border-gray-800">
      <video src="<?php echo sanitize(to_web_path($video['file_path'])); ?>" poster="<?php echo $video['thumbnail_path'] ? sanitize(to_web_path($video['thumbnail_path'])) : '';?>" controls class="w-full h-full"></video>
    </div>
    <h1 class="text-xl font-semibold mt-4"><?php echo sanitize($video['title']); ?></h1>
    <div class="text-sm text-gray-400 mt-1">by <a href="channel.php?id=<?php echo (int)$video['cid']; ?>" class="text-rose-400 hover:underline"><?php echo sanitize($video['channel_name'] ?: $video['username']); ?></a> ? <?php echo (int)$video['views'] + 1; ?> views</div>
    <p class="mt-3 text-gray-300 whitespace-pre-line"><?php echo nl2br(sanitize($video['description'])); ?></p>

    <section class="mt-6">
      <h2 class="font-semibold mb-3">Comments (<?php echo count($comments); ?>)</h2>
      <?php if (is_logged_in()): ?>
        <form method="post" class="mb-4">
          <textarea name="comment" rows="3" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2" placeholder="Add a comment..."></textarea>
          <div class="mt-2 flex justify-end">
            <button class="px-4 py-2 rounded-md bg-rose-600 hover:bg-rose-500">Comment</button>
          </div>
        </form>
      <?php else: ?>
        <div class="text-sm text-gray-400 mb-4">Please <a class="text-rose-400 hover:underline" href="login.php">login</a> to comment.</div>
      <?php endif; ?>
      <div class="space-y-4">
        <?php foreach ($comments as $c): ?>
          <div class="bg-gray-900 border border-gray-800 rounded-md p-3">
            <div class="text-xs text-gray-400 mb-1"><?php echo sanitize($c['username']); ?> ? <?php echo sanitize($c['created_at']); ?></div>
            <div class="text-sm text-gray-200"><?php echo nl2br(sanitize($c['content'])); ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </div>
  <aside>
    <h3 class="font-semibold mb-3">More videos</h3>
    <div class="space-y-3">
      <?php $more = fetch_all("SELECT id, title, thumbnail_path FROM videos WHERE id <> ? ORDER BY created_at DESC LIMIT 8", 'i', [$id]); ?>
      <?php foreach ($more as $m): ?>
        <a href="watch.php?id=<?php echo (int)$m['id']; ?>" class="flex gap-3">
          <div class="w-36 aspect-video bg-gray-900 rounded-md overflow-hidden border border-gray-800">
            <?php if (!empty($m['thumbnail_path'])): ?>
              <img src="<?php echo sanitize(to_web_path($m['thumbnail_path'])); ?>" class="w-full h-full object-cover" />
            <?php else: ?>
              <div class="w-full h-full flex items-center justify-center text-gray-600"><i class="fa-regular fa-image"></i></div>
            <?php endif; ?>
          </div>
          <div class="flex-1 text-sm line-clamp-2"><?php echo sanitize($m['title']); ?></div>
        </a>
      <?php endforeach; ?>
    </div>
  </aside>
</div>
<?php require_once __DIR__ . '/common/footer.php'; ?>
