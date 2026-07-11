<?php
// includes/footer.php — Shared footer file

// Fallback logic for base URL pathing
if (!isset($base_url)) {
    $base_url = './';
}

$site_name = defined('SITE_NAME') ? SITE_NAME : 'Hansh Raj Joshi';
?>
</div><!-- end page-wrapper -->

<!-- ── FOOTER ── -->
<footer>
  <div class="footer-inner">
    <div class="footer-logo"><?php echo htmlspecialchars($site_name); ?></div>
    <div class="footer-links">
      <a href="<?php echo $base_url; ?>index.php">Home</a>
      <a href="<?php echo $base_url; ?>pages/about.php">About</a>
      <a href="<?php echo $base_url; ?>pages/projects.php">Projects</a>
      <a href="<?php echo $base_url; ?>pages/certificates.php">Certificates</a>
      <a href="<?php echo $base_url; ?>pages/contact.php">Contact</a>
    </div>
    <div class="footer-copy">© <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_name); ?>. All rights reserved.</div>
  </div>
</footer>

<!-- Shared JavaScript files -->
<script src="<?php echo $base_url; ?>js/main.js"></script>
<script src="<?php echo $base_url; ?>js/animations.js"></script>

<?php if (isset($page_js) && is_array($page_js)): ?>
  <?php foreach ($page_js as $js_file): ?>
    <script src="<?php echo $base_url; ?>js/<?php echo htmlspecialchars($js_file); ?>"></script>
  <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
