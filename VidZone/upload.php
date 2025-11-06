<?php
require_once __DIR__ . '/common/header.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $description = trim($_POST['description'] ?? '');

  if ($title === '' || empty($_FILES['video']['name'])) {
    set_flash('error', 'Title and video file are required.');
  } else {
    $videoResult = upload_file($_FILES['video'], ['video/mp4','video/webm','application/octet-stream'], UPLOADS_DIR, 'video');
    if (!$videoResult[0]) {
      set_flash('error', 'Video upload failed: ' . $videoResult[1]);
    } else {
      $thumbPath = null;
      if (!empty($_FILES['thumbnail']['name'])) {
        $thumbResult = upload_file($_FILES['thumbnail'], ['image/jpeg','image/png','image/webp'], UPLOADS_DIR, 'thumb');
        if ($thumbResult[0]) {
          $thumbPath = $thumbResult[1];
        }
      }
      $userId = (int)current_user()['id'];
      $channel = fetch_one("SELECT id FROM channels WHERE user_id = ? ORDER BY id ASC LIMIT 1", 'i', [$userId]);
      $channelId = $channel ? (int)$channel['id'] : null;
      $ok = exec_stmt(
        "INSERT INTO videos (user_id, channel_id, title, description, file_path, thumbnail_path) VALUES (?,?,?,?,?,?)",
        'iissss',
        [$userId, $channelId, $title, $description, $videoResult[1], $thumbPath]
      );
      if ($ok) {
        set_flash('success', 'Video uploaded successfully.');
        redirect('watch.php?id=' . last_insert_id());
      } else {
        set_flash('error', 'Failed to save video.');
      }
    }
  }
}
?>
<div class="max-w-xl mx-auto">
  <h1 class="text-2xl font-semibold mb-6">Upload a video</h1>
  <form method="post" enctype="multipart/form-data" class="space-y-4">
    <div>
      <label class="block text-sm mb-1">Title</label>
      <input type="text" name="title" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2" />
    </div>
    <div>
      <label class="block text-sm mb-1">Description</label>
      <textarea name="description" rows="4" class="w-full bg-gray-900 border border-gray-800 rounded-md px-3 py-2"></textarea>
    </div>
    <div>
      <label class="block text-sm mb-1">Video file (MP4/WebM)</label>
      <input type="file" name="video" accept="video/mp4,video/webm" class="w-full text-sm" />
    </div>
    <div>
      <label class="block text-sm mb-1">Thumbnail (optional)</label>
      <input type="file" name="thumbnail" accept="image/*" class="w-full text-sm" />
    </div>
    <button type="submit" class="px-4 py-2 rounded-md bg-rose-600 hover:bg-rose-500">Upload</button>
  </form>
</div>
<?php require_once __DIR__ . '/common/footer.php'; ?>
