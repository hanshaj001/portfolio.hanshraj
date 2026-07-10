<?php
// pages/certificates.php — Certifications and Workshops page

$current_page = 'certificates';
$base_url = '../';
$page_title = 'Certifications & Workshops';
$page_desc = 'Certifications, training courses, and college workshops completed by Hansh Raj Joshi, including AI Training from Skill Labs.';
$page_css = ['certificates.css'];

// Include Database connection helper
require_once '../includes/db.php';
$db = get_db_connection();

$certificates = [];

if ($db) {
    try {
        $stmt = $db->query("SELECT * FROM certificates ORDER BY id ASC");
        $certificates = $stmt->fetchAll();
    } catch (PDOException $e) {
        $certificates = []; // Fallback on database failure
    }
}

// Graceful fallback if database is not available
if (empty($certificates)) {
    $certificates = [
        [
            'title' => 'AI Training',
            'issuer' => 'Skill Labs',
            'date_info' => 'Completed',
            'icon' => '🤖'
        ],
        [
            'title' => 'Multiple Workshops',
            'issuer' => 'Uniglobe College',
            'date_info' => 'Organized and Participated',
            'icon' => '🏫'
        ]
    ];
}

// Include Header template
require_once '../includes/header.php';
?>

<!-- ── PAGE HERO ── -->
<section class="page-hero">
  <div class="section-label">Achievements</div>
  <h1 class="section-title">Certificates & <em>Workshops</em></h1>
  <p>Academic workshops and professional training programs I have completed.</p>
</section>

<!-- ── CERTIFICATES GRID ── -->
<section class="certificates-section">
  <?php foreach ($certificates as $cert): ?>
    <div class="cert-card observe">
      <div class="cert-icon-wrapper">
        <?php echo htmlspecialchars($cert['icon']); ?>
      </div>
      <div class="cert-body">
        <h2 class="cert-title"><?php echo htmlspecialchars($cert['title']); ?></h2>
        <div class="cert-issuer"><?php echo htmlspecialchars($cert['issuer']); ?></div>
      </div>
      <div class="cert-footer">
        <span class="cert-date"><?php echo htmlspecialchars($cert['date_info']); ?></span>
      </div>
    </div>
  <?php endforeach; ?>
</section>

<!-- CTA -->
<section class="cert-cta">
  <div class="cert-cta-inner observe">
    <h2 class="section-title">Looking for a <em>dedicated developer?</em></h2>
    <p>I bring theoretical knowledge from my BCSIT program and practical execution from hands-on trainings to the table.</p>
    <a href="contact.php" class="btn btn-primary">Work with Me →</a>
  </div>
</section>

<?php
// Include Footer template
require_once '../includes/footer.php';
?>
