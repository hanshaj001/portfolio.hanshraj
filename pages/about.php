<?php
// pages/about.php — About Me Page

$current_page = 'about';
$base_url = '../';
$page_title = 'About Hansh Raj Joshi';
$page_desc = 'Learn more about Hansh Raj Joshi, a software developer pursuing BCSIT at Uniglobe College, Kathmandu, Nepal.';
$page_css = ['about.css'];

// Include Header template
require_once '../includes/header.php';
?>

<!-- ── PAGE HERO ── -->
<section class="page-hero">
  <div class="section-label">Get to know me</div>
  <h1 class="section-title">Who is <em>Hansh Raj Joshi?</em></h1>
  <p>Developer · Student · Builder</p>
</section>

<!-- ── ABOUT CONTENT ── -->
<section class="about-layout">
  <div class="about-avatar-col observe">
    <div class="about-avatar">
      <?php if (file_exists('../hansh.jpeg')): ?>
        <img src="../hansh.jpeg" alt="Hansh Raj Joshi Profile Image" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
      <?php else: ?>
        HRJ
      <?php endif; ?>
    </div>
    <div class="about-meta-card">
      <div class="meta-row"><span>📍</span> Kathmandu, Nepal</div>
      <div class="meta-row"><span>🎓</span> BCSIT — Uniglobe College</div>
      <div class="meta-row"><span>💼</span> Open to Opportunities</div>
      <div class="meta-row"><span>✉️</span> joshihanshraj635@gmail.com</div>
    </div>
    <div class="social-btns">
      <a href="https://www.linkedin.com/in/hansh-raj-joshi-356331326/" target="_blank" class="btn btn-primary">LinkedIn →</a>
      <a href="https://github.com/hanshaj001" target="_blank" class="btn btn-outline">GitHub →</a>
    </div>
  </div>

  <div class="about-text-col">
    <div class="section-label">My Story</div>
    <h2 class="about-heading">Passionate about building <em>meaningful</em> software.</h2>
    <p>I'm Hansh Raj Joshi, a software developer currently pursuing my BCSIT degree at Uniglobe College, Kathmandu, Nepal. My journey in tech started with curiosity — breaking apart websites to understand how they worked — and turned into a passion for creating things from scratch.</p>
    <p>I've built full-stack web applications including a <strong>Blood Donation Portal</strong> and an <strong>Expense Tracker</strong>, working across the entire stack from database design with MySQL to PHP backends and responsive JavaScript frontends.</p>
    <p>Beyond code, I actively participate in workshops and training programs. I've attended multiple workshops organised by Uniglobe College and completed AI training through Skill Labs, always looking to expand my horizons.</p>

    <!-- Education -->
    <div class="about-section">
      <div class="section-label">Education</div>
      <div class="edu-card observe">
        <div class="edu-icon">🎓</div>
        <div>
          <h4>Bachelor of Computer Science & IT (BCSIT)</h4>
          <p>Uniglobe College, Kathmandu, Nepal</p>
          <span class="tag">Currently Pursuing</span>
        </div>
      </div>
    </div>

    <!-- Certifications Summary -->
    <div class="about-section">
      <div class="section-label">Certifications & Workshops</div>
      <div class="cert-grid">
        <div class="cert-item observe">
          <span class="cert-icon">🤖</span>
          <div>
            <strong>AI Training</strong>
            <p>Skill Labs</p>
          </div>
        </div>
        <div class="cert-item observe">
          <span class="cert-icon">🏫</span>
          <div>
            <strong>Multiple Workshops</strong>
            <p>Uniglobe College</p>
          </div>
        </div>
      </div>
      <div style="margin-top: 1.5rem;">
        <a href="certificates.php" class="learn-more">View Full Credentials & Certificates →</a>
      </div>
    </div>
  </div>
</section>

<?php
// Include Footer template
require_once '../includes/footer.php';
?>
