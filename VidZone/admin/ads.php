<?php
require_once __DIR__ . '/common/config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $content = $_POST['content_html'] ?? '';
  $active = isset($_POST['is_active']) ? 1 : 0;
  if ($title !== '' && $content !== '') {
    exec_stmt("INSERT INTO ads (title, content_html, is_active) VALUES (?,?,?)", 'ssi', [$title, $content, $active]);
    set_flash('success', 'Ad created.');
    header('Location: ads.php');
    exit;
  } else {
    set_flash('error', 'Title and content are required.');
  }
}

if (isset($_GET['toggle'])) {
  $id = (int)$_GET['toggle'];
  exec_stmt("UPDATE ads SET is_active = 1 - is_active WHERE id=?", 'i', [$id]);
  header('Location: ads.php');
  exit;
}

if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  exec_stmt("DELETE FROM ads WHERE id=?", 'i', [$id]);
  header('Location: ads.php');
  exit;
}

$ads = fetch_all("SELECT * FROM ads ORDER BY created_at DESC");
?>
<?php include __DIR__ . '/common/header.php'; ?>
<h1 class="text-2xl font-semibold mb-4">Ads</h1>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <div>
    <h2 class="font-semibold mb-2">Create new ad</h2>
    <form method="post" class="space-y-3">
      <div>
        <label class="block text-sm mb-1">Title</label>
        <input type="text" name="title" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2" />
      </div>
      <div>
        <label class="block text-sm mb-1">Content HTML</label>
        <textarea name="content_html" rows="6" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2"></textarea>
      </div>
      <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" class="form-checkbox"> Active</label>
      <button class="px-4 py-2 rounded-md bg-rose-600 hover:bg-rose-500">Create</button>
    </form>
  </div>
  <div>
    <h2 class="font-semibold mb-2">Existing ads</h2>
    <div class="space-y-3">
      <?php foreach ($ads as $a): ?>
        <div class="p-3 bg-gray-900 border border-gray-800 rounded-lg">
          <div class="flex items-center justify-between">
            <div>
              <div class="font-medium"><?php echo sanitize($a['title']); ?></div>
              <div class="text-xs text-gray-500">Created <?php echo sanitize($a['created_at']); ?> ? <?php echo $a['is_active'] ? 'Active' : 'Inactive'; ?></div>
            </div>
            <div class="text-sm flex items-center gap-3">
              <a class="text-rose-400 hover:underline" href="ads.php?toggle=<?php echo (int)$a['id']; ?>"><?php echo $a['is_active'] ? 'Deactivate' : 'Activate'; ?></a>
              <a class="text-rose-400 hover:underline" href="ads.php?delete=<?php echo (int)$a['id']; ?>" onclick="return confirm('Delete ad?');">Delete</a>
            </div>
          </div>
          <div class="mt-3 text-gray-300 text-sm border-t border-gray-800 pt-3">
            <?php echo $a['content_html']; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php include __DIR__ . '/common/footer.php'; ?>