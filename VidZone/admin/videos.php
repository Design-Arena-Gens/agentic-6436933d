<?php
require_once __DIR__ . '/common/config.php';
require_admin();

if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $v = fetch_one("SELECT file_path, thumbnail_path FROM videos WHERE id=?", 'i', [$id]);
  if ($v) {
    @unlink($v['file_path']);
    if (!empty($v['thumbnail_path'])) { @unlink($v['thumbnail_path']); }
  }
  exec_stmt("DELETE FROM videos WHERE id=?", 'i', [$id]);
  set_flash('success', 'Video deleted.');
  header('Location: videos.php');
  exit;
}

$rows = fetch_all("SELECT v.id, v.title, u.username, v.views, v.created_at FROM videos v JOIN users u ON v.user_id=u.id ORDER BY v.created_at DESC LIMIT 200");
?>
<?php include __DIR__ . '/common/header.php'; ?>
<h1 class="text-2xl font-semibold mb-4">Videos</h1>
<div class="overflow-x-auto">
  <table class="min-w-full text-sm">
    <thead class="text-gray-400"><tr><th class="text-left p-2">ID</th><th class="text-left p-2">Title</th><th class="text-left p-2">User</th><th class="text-left p-2">Views</th><th class="text-left p-2">Created</th><th class="text-left p-2">Actions</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr class="border-t border-gray-800">
        <td class="p-2"><?php echo (int)$r['id']; ?></td>
        <td class="p-2"><?php echo sanitize($r['title']); ?></td>
        <td class="p-2"><?php echo sanitize($r['username']); ?></td>
        <td class="p-2"><?php echo (int)$r['views']; ?></td>
        <td class="p-2"><?php echo sanitize($r['created_at']); ?></td>
        <td class="p-2">
          <a class="text-rose-400 hover:underline" href="videos.php?delete=<?php echo (int)$r['id']; ?>" onclick="return confirm('Delete video?');">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/common/footer.php'; ?>