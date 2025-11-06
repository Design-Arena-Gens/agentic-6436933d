<?php
require_once __DIR__ . '/common/config.php';
require_admin();

if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  exec_stmt("DELETE FROM comments WHERE id=?", 'i', [$id]);
  set_flash('success', 'Comment deleted.');
  header('Location: comments.php');
  exit;
}

$rows = fetch_all("SELECT c.id, c.content, c.created_at, u.username, v.title FROM comments c JOIN users u ON c.user_id=u.id JOIN videos v ON c.video_id=v.id ORDER BY c.created_at DESC LIMIT 200");
?>
<?php include __DIR__ . '/common/header.php'; ?>
<h1 class="text-2xl font-semibold mb-4">Comments</h1>
<div class="space-y-3">
  <?php foreach ($rows as $r): ?>
    <div class="p-3 bg-gray-900 border border-gray-800 rounded-lg">
      <div class="text-xs text-gray-400 mb-1"><?php echo sanitize($r['username']); ?> on <span class="italic"><?php echo sanitize($r['title']); ?></span> ? <?php echo sanitize($r['created_at']); ?></div>
      <div class="text-sm mb-2"><?php echo nl2br(sanitize($r['content'])); ?></div>
      <a class="text-rose-400 text-xs hover:underline" href="comments.php?delete=<?php echo (int)$r['id']; ?>" onclick="return confirm('Delete comment?');">Delete</a>
    </div>
  <?php endforeach; ?>
</div>
<?php include __DIR__ . '/common/footer.php'; ?>