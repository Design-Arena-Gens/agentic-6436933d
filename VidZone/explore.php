<?php
require_once __DIR__ . '/common/header.php';

$q = trim($_GET['q'] ?? '');
$videos = [];
if ($q !== '') {
  $like = '%' . $q . '%';
  $videos = fetch_all("SELECT v.*, u.username FROM videos v JOIN users u ON v.user_id = u.id WHERE v.title LIKE ? OR v.description LIKE ? ORDER BY v.created_at DESC LIMIT 48", 'ss', [$like, $like]);
}
?>
<h1 class="text-xl font-semibold mb-4">Explore</h1>
<form method="get" class="mb-6">
  <input type="text" name="q" value="<?php echo sanitize($q); ?>" placeholder="Search videos..." class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2" />
</form>
<?php if ($q === ''): ?>
  <div class="text-gray-400">Search for videos by title or description.</div>
<?php elseif (empty($videos)): ?>
  <div class="text-gray-400">No results for "<?php echo sanitize($q); ?>".</div>
<?php else: ?>
  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
    <?php foreach ($videos as $v): ?>
      <a href="watch.php?id=<?php echo (int)$v['id']; ?>" class="block group">
        <div class="aspect-video bg-gray-900 rounded-lg overflow-hidden border border-gray-800">
          <?php if (!empty($v['thumbnail_path'])): ?>
            <img src="<?php echo sanitize(to_web_path($v['thumbnail_path'])); ?>" alt="thumb" class="w-full h-full object-cover group-hover:opacity-90" />
          <?php else: ?>
            <div class="w-full h-full flex items-center justify-center text-gray-600"><i class="fa-regular fa-image text-2xl"></i></div>
          <?php endif; ?>
        </div>
        <div class="mt-2 text-sm">
          <div class="font-medium line-clamp-2 group-hover:text-gray-200"><?php echo sanitize($v['title']); ?></div>
          <div class="text-xs text-gray-500 mt-1">by <?php echo sanitize($v['username']); ?> ? <?php echo (int)$v['views']; ?> views</div>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php require_once __DIR__ . '/common/footer.php'; ?>
