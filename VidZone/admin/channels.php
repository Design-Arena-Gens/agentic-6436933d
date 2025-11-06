<?php
require_once __DIR__ . '/common/config.php';
require_admin();

if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  exec_stmt("DELETE FROM channels WHERE id=?", 'i', [$id]);
  set_flash('success', 'Channel deleted.');
  header('Location: channels.php');
  exit;
}

$rows = fetch_all("SELECT c.id, c.name, u.username, c.created_at FROM channels c JOIN users u ON c.user_id=u.id ORDER BY c.created_at DESC LIMIT 200");
?>
<?php include __DIR__ . '/common/header.php'; ?>
<h1 class="text-2xl font-semibold mb-4">Channels</h1>
<div class="overflow-x-auto">
  <table class="min-w-full text-sm">
    <thead class="text-gray-400"><tr><th class="text-left p-2">ID</th><th class="text-left p-2">Name</th><th class="text-left p-2">Owner</th><th class="text-left p-2">Created</th><th class="text-left p-2">Actions</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr class="border-t border-gray-800">
        <td class="p-2"><?php echo (int)$r['id']; ?></td>
        <td class="p-2"><?php echo sanitize($r['name']); ?></td>
        <td class="p-2"><?php echo sanitize($r['username']); ?></td>
        <td class="p-2"><?php echo sanitize($r['created_at']); ?></td>
        <td class="p-2"><a class="text-rose-400 hover:underline" href="channels.php?delete=<?php echo (int)$r['id']; ?>" onclick="return confirm('Delete channel?');">Delete</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/common/footer.php'; ?>