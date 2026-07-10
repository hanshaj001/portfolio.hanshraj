<?php
// pages/skills.php — Skills Page

$current_page = 'skills';
$base_url = '../';
$page_title = 'Skills & Technologies';
$page_desc = 'Discover the languages, tools, and databases Hansh Raj Joshi uses for building applications, including JavaScript, PHP, Java, MySQL, and Git.';
$page_css = ['skills.css'];

// Include Header
require_once '../includes/header.php';
?>

<!-- ── PAGE HERO ── -->
<section class="page-hero">
  <div class="section-label">My Toolkit</div>
  <h1 class="section-title">Skills & <em>Technologies</em></h1>
  <p>The tools and languages I use to bring ideas to life.</p>
</section>

<!-- ── SKILLS PROGRESS GRIDS ── -->
<section class="skills-section">
  <!-- Languages Column -->
  <div class="skills-col observe">
    <div class="section-label">Languages</div>
    <h3 class="skills-group-title">Programming Languages</h3>
    <div class="skills-list">
      <div class="skill-item">
        <div class="skill-info">
          <span class="skill-icon">🟡</span>
          <span>JavaScript</span>
        </div>
        <div class="skill-bar">
          <div class="skill-fill" style="--w:75%"></div>
        </div>
        <span class="skill-pct">75%</span>
      </div>
      <div class="skill-item">
        <div class="skill-info">
          <span class="skill-icon">🐘</span>
          <span>PHP</span>
        </div>
        <div class="skill-bar">
          <div class="skill-fill" style="--w:70%"></div>
        </div>
        <span class="skill-pct">70%</span>
      </div>
      <div class="skill-item">
        <div class="skill-info">
          <span class="skill-icon">☕</span>
          <span>Java</span>
        </div>
        <div class="skill-bar">
          <div class="skill-fill" style="--w:60%"></div>
        </div>
        <span class="skill-pct">60%</span>
      </div>
      <div class="skill-item">
        <div class="skill-info">
          <span class="skill-icon">🌐</span>
          <span>HTML &amp; CSS</span>
        </div>
        <div class="skill-bar">
          <div class="skill-fill" style="--w:90%"></div>
        </div>
        <span class="skill-pct">90%</span>
      </div>
    </div>
  </div>

  <!-- Databases & Tools Column -->
  <div class="skills-col observe">
    <div class="section-label">Database & Tools</div>
    <h3 class="skills-group-title">Databases & Utilities</h3>
    <div class="skills-list">
      <div class="skill-item">
        <div class="skill-info">
          <span class="skill-icon">🗄️</span>
          <span>MySQL</span>
        </div>
        <div class="skill-bar">
          <div class="skill-fill" style="--w:70%"></div>
        </div>
        <span class="skill-pct">70%</span>
      </div>
      <div class="skill-item">
        <div class="skill-info">
          <span class="skill-icon">📊</span>
          <span>DBMS Concepts</span>
        </div>
        <div class="skill-bar">
          <div class="skill-fill" style="--w:72%"></div>
        </div>
        <span class="skill-pct">72%</span>
      </div>
      <div class="skill-item">
        <div class="skill-info">
          <span class="skill-icon">🐙</span>
          <span>Git &amp; GitHub</span>
        </div>
        <div class="skill-bar">
          <div class="skill-fill" style="--w:75%"></div>
        </div>
        <span class="skill-pct">75%</span>
      </div>
      <div class="skill-item">
        <div class="skill-info">
          <span class="skill-icon">💻</span>
          <span>VS Code</span>
        </div>
        <div class="skill-bar">
          <div class="skill-fill" style="--w:88%"></div>
        </div>
        <span class="skill-pct">88%</span>
      </div>
    </div>
  </div>
</section>

<!-- Tag Cloud -->
<section class="tag-cloud-section observe">
  <div class="section-label" style="justify-content:center">All Skills</div>
  <h2 class="section-title" style="text-align:center">My Full <em>Skill Set</em></h2>
  <div class="tag-cloud">
    <span class="tc-tag tc-lg">JavaScript</span>
    <span class="tc-tag tc-md">PHP</span>
    <span class="tc-tag tc-lg">HTML</span>
    <span class="tc-tag tc-lg">CSS</span>
    <span class="tc-tag tc-md">Java</span>
    <span class="tc-tag tc-sm">MySQL</span>
    <span class="tc-tag tc-md">Git</span>
    <span class="tc-tag tc-sm">GitHub</span>
    <span class="tc-tag tc-sm">VS Code</span>
    <span class="tc-tag tc-sm">DBMS</span>
    <span class="tc-tag tc-sm">REST APIs</span>
    <span class="tc-tag tc-sm">Responsive Design</span>
  </div>
</section>

<?php
// Include Footer
require_once '../includes/footer.php';
?>
