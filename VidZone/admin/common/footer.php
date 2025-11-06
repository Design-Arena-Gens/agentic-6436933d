  </main>
  <script>
    document.addEventListener('contextmenu', e => e.preventDefault(), { passive: false });
    document.addEventListener('keydown', e => { if ((e.ctrlKey || e.metaKey) && ['+','-','0','=',].includes(e.key)) e.preventDefault(); }, { passive: false });
    document.addEventListener('wheel', e => { if (e.ctrlKey) e.preventDefault(); }, { passive: false });
  </script>
</body>
</html>
