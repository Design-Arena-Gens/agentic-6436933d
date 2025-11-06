<?php
require_once __DIR__ . '/common/config.php';
require_admin();

if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  if ($id !== (int)current_user()['id']) { // prevent self-delete
    exec_stmt("DELETE FROM users WHERE id=?", 'i', [$id]);
    set_flash('success', 'User deleted.');
  } else {
    set_flash('error', 'Cannot delete your own account.');
  }
  header('Location: users.php');
  exit;
}

$users = fetch_all("SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 200");
?>
<?php include __DIR__ . '/common/header.php'; ?>
<h1 class="text-2xl font-semibold mb-4">Users</h1>
<div class="overflow-x-auto">
  <table class="min-w-full text-sm">
    <thead class="text-gray-400">
      <tr>
        <th class="text-left p-2">ID</th>
        <th class="text-left p-2">Username</th>
        <th class="text-left p-2">Email</th>
        <th class="text-left p-2">Role</th>
        <th class="text-left p-2">Created</th>
        <th class="text-left p-2">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr class="border-t border-gray-800">
          <td class="p-2"><?php echo (int)$u['id']; ?></td>
          <td class="p-2"><?php echo sanitize($u['username']); ?></td>
          <td class="p-2"><?php echo sanitize($u['email']); ?></td>
          <td class="p-2 uppercase text-xs"><?php echo sanitize($u['role']); ?></td>
          <td class="p-2"><?php echo sanitize($u['created_at']); ?></td>
          <td class="p-2">
            <a class="text-rose-400 hover:underline" href="users.php?delete=<?php echo (int)$u['id']; ?>" onclick="return confirm('Delete user? This cannot be undone.');">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/common/footer.php'; ?>