  </main>
  <footer class="border-t border-gray-800 py-6">
    <div class="max-w-7xl mx-auto px-4 text-xs text-gray-400 flex items-center justify-between">
      <span>? <?php echo date('Y'); ?> VidZone</span>
      <div class="flex items-center gap-4">
        <a href="index.php" class="hover:text-gray-200">About</a>
        <a href="index.php" class="hover:text-gray-200">Terms</a>
        <a href="index.php" class="hover:text-gray-200">Privacy</a>
      </div>
    </div>
  </footer>
  <script>
    // Disable right-click
    document.addEventListener('contextmenu', function (e) { e.preventDefault(); }, { passive: false });

    // Disable zoom via keyboard (Ctrl/Cmd +/-/0)
    document.addEventListener('keydown', function (e) {
      const key = e.key;
      if ((e.ctrlKey || e.metaKey) && (key === '+' || key === '-' || key === '=' || key === '0')) {
        e.preventDefault();
      }
    }, { passive: false });

    // Disable zoom via wheel (Ctrl + wheel)
    document.addEventListener('wheel', function (e) {
      if (e.ctrlKey) {
        e.preventDefault();
      }
    }, { passive: false });

    // Disable pinch-zoom on touch devices
    document.addEventListener('touchmove', function (e) {
      if (e.scale && e.scale !== 1) {
        e.preventDefault();
      }
    }, { passive: false });
  </script>
</body>
</html>
