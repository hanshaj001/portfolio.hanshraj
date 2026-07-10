<?php
// index.php — Homepage

$current_page = 'home';
$base_url = './';
$page_title = 'Hansh Raj Joshi — Software Developer';
$page_desc = 'Portfolio of Hansh Raj Joshi, a Software Developer based in Kathmandu, Nepal. Specialize in PHP, MySQL, JavaScript, HTML & CSS.';

// Include Database Connection
require_once 'includes/db.php';
$db = get_db_connection();

$featured_projects = [];

if ($db) {
    try {
        $stmt = $db->query("SELECT * FROM projects WHERE is_featured = 1 ORDER BY project_number ASC LIMIT 2");
        $featured_projects = $stmt->fetchAll();
    } catch (PDOException $e) {
        $featured_projects = []; // Fallback if query fails
    }
}

// Fallback static array if database is not available
if (empty($featured_projects)) {
    $featured_projects = [
        [
            'project_number' => '01',
            'title' => 'Blood Donation Portal',
            'project_type' => 'Frontend',
            'description' => 'A responsive web platform designed to connect blood donors with patients in need. The portal streamlines the donation process — users can register as donors, find compatible donors by blood type, and get hospital/blood bank information. Built entirely on the frontend with a clean, accessible UI.',
            'tech_stack' => 'HTML,CSS,JavaScript',
            'github_link' => 'https://github.com/hanshaj001/Blood_Donation_Project'
        ],
        [
            'project_number' => '02',
            'title' => 'Expense Tracker',
            'project_type' => 'Full Stack',
            'description' => 'A full-stack personal finance application to log daily income and expenses, categorise spending, and visualise financial trends. The backend is built with PHP and MySQL, offering secure user authentication, persistent data storage, and a real-time dashboard with spending summaries.',
            'tech_stack' => 'PHP,MySQL,JavaScript,HTML,CSS',
            'github_link' => 'https://github.com/hanshaj001/expense_tracker'
        ]
    ];
}

// Include Header
require_once 'includes/header.php';
?>

<!-- ── HERO ── -->
<section class="hero animate-fade-in">
  <div class="hero-text">
    <div class="hero-greeting fade-up">
      <span class="dot"></span> Hello There!
    </div>
    <h1 class="hero-heading fade-up delay-1">
      I'm <em>Hansh Raj</em><br>
      Joshi, Software<br>
      Developer.
    </h1>
    <p class="hero-bio fade-up delay-2">
      Currently pursuing BCSIT from Uniglobe College, Kathmandu. I build full-stack web applications and love turning ideas into working products.
    </p>
    <div class="hero-btns fade-up delay-3">
      <a href="pages/projects.php" class="btn btn-primary">View My Projects <span class="arrow">→</span></a>
      <a href="pages/contact.php" class="btn btn-outline">Hire Me</a>
    </div>
    <div class="hero-location fade-up delay-4">
      <span class="pin">📍</span> Kathmandu, Nepal
    </div>
  </div>

  <div class="hero-visual fade-up delay-2">
    <div class="hero-card-stack">
      <div class="float-badge badge-top">Full Stack</div>
      <div class="avatar-ring">
        <div class="avatar-initials">
          <?php if (file_exists('hansh.jpeg')): ?>
            <img src="hansh.jpeg" alt="Image of Hansh Raj Joshi">
          <?php else: ?>
            HRJ
          <?php endif; ?>
        </div>
      </div>
      <div class="float-badge badge-bottom">Open to Work</div>
    </div>
    <div class="hero-skills-orbit">
      <span class="orbit-tag">JavaScript</span>
      <span class="orbit-tag">PHP</span>
      <span class="orbit-tag">Java</span>
      <span class="orbit-tag">MySQL</span>
      <span class="orbit-tag">HTML/CSS</span>
    </div>
  </div>
</section>

<!-- ── MARQUEE ── -->
<div class="marquee-wrap">
  <div class="marquee-track">
    <span>JavaScript</span><span class="sep">✦</span>
    <span>PHP</span><span class="sep">✦</span>
    <span>Java</span><span class="sep">✦</span>
    <span>HTML &amp; CSS</span><span class="sep">✦</span>
    <span>MySQL</span><span class="sep">✦</span>
    <span>Git &amp; GitHub</span><span class="sep">✦</span>
    <span>VS Code</span><span class="sep">✦</span>
    <span>Full Stack</span><span class="sep">✦</span>
    <!-- duplicate for seamless loop -->
    <span>JavaScript</span><span class="sep">✦</span>
    <span>PHP</span><span class="sep">✦</span>
    <span>Java</span><span class="sep">✦</span>
    <span>HTML &amp; CSS</span><span class="sep">✦</span>
    <span>MySQL</span><span class="sep">✦</span>
    <span>Git &amp; GitHub</span><span class="sep">✦</span>
    <span>VS Code</span><span class="sep">✦</span>
    <span>Full Stack</span><span class="sep">✦</span>
  </div>
</div>

<!-- ── SERVICES / WHAT I DO ── -->
<section class="services-section">
  <div class="services-header">
    <div>
      <div class="section-label">What I Do</div>
      <h2 class="section-title">Services <em>I Offer</em></h2>
    </div>
    <a href="pages/projects.php" class="btn btn-outline">View Projects <span>→</span></a>
  </div>

  <div class="services-grid">
    <div class="card observe">
      <div class="card-icon">🖥️</div>
      <h3>Frontend Development</h3>
      <p>Crafting responsive, accessible interfaces using HTML, CSS, and JavaScript that look great on all devices.</p>
      <a href="pages/projects.php" class="learn-more">Learn more →</a>
    </div>
    <div class="card observe">
      <div class="card-icon">⚙️</div>
      <h3>Backend Development</h3>
      <p>Building server-side logic and REST APIs with PHP and MySQL. Clean, efficient database-driven applications.</p>
      <a href="pages/projects.php" class="learn-more">Learn more →</a>
    </div>
    <div class="card observe">
      <div class="card-icon">🗄️</div>
      <h3>Database Design</h3>
      <p>Designing and managing relational databases with MySQL — from schema design to query optimisation.</p>
      <a href="pages/skills.php" class="learn-more">Learn more →</a>
    </div>
  </div>
</section>

<!-- ── FEATURED PROJECTS ── -->
<section class="featured-section">
  <div class="section-label">Featured Work</div>
  <h2 class="section-title">Projects I've <em>Built</em></h2>

  <div class="featured-grid">
    <?php foreach ($featured_projects as $proj): ?>
      <div class="featured-card observe">
        <div class="fc-badge <?php echo ($proj['project_type'] === 'Frontend') ? 'tag-accent' : 'tag-green'; ?>">
          <?php echo htmlspecialchars($proj['project_type']); ?>
        </div>
        <h3><?php echo htmlspecialchars($proj['title']); ?></h3>
        <p><?php echo htmlspecialchars($proj['description']); ?></p>
        <div class="fc-tags">
          <?php 
          $tags = explode(',', $proj['tech_stack']);
          foreach ($tags as $tag): 
          ?>
            <span class="tag"><?php echo htmlspecialchars(trim($tag)); ?></span>
          <?php endforeach; ?>
        </div>
        <div class="fc-links">
          <a href="<?php echo htmlspecialchars($proj['github_link']); ?>" target="_blank" class="btn btn-primary">GitHub →</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ── STATS ── -->
<section class="stats-section">
  <div class="stats-inner">
    <div class="stat observe">
      <span class="stat-num">2+</span>
      <span class="stat-label">Projects Built</span>
    </div>
    <div class="stat observe">
      <span class="stat-num">6+</span>
      <span class="stat-label">Technologies</span>
    </div>
    <div class="stat observe">
      <span class="stat-num">BCSIT</span>
      <span class="stat-label">Current Degree</span>
    </div>
    <div class="stat observe">
      <span class="stat-num">KTM</span>
      <span class="stat-label">Based in Nepal</span>
    </div>
  </div>
</section>

<?php
// Include Footer
require_once 'includes/footer.php';
?>
