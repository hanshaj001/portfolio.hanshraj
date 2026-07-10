<?php
// pages/projects.php — Projects Portfolio Page

$current_page = 'projects';
$base_url = '../';
$page_title = 'Projects';
$page_desc = 'Portfolio showcase of software developer Hansh Raj Joshi, showcasing web applications like Blood Donation Portal and Expense Tracker.';
$page_css = ['projects.css'];

// Include Database connection helper
require_once '../includes/db.php';
$db = get_db_connection();

$projects = [];

if ($db) {
    try {
        $stmt = $db->query("SELECT * FROM projects ORDER BY project_number ASC");
        $projects = $stmt->fetchAll();
    } catch (PDOException $e) {
        $projects = []; // Fallback on error
    }
}

// Graceful fallback if database is not available or query failed
if (empty($projects)) {
    $projects = [
        [
            'project_number' => '01',
            'title' => 'Blood Donation Portal',
            'project_type' => 'Frontend',
            'description' => 'A responsive web platform designed to connect blood donors with patients in need. The portal streamlines the donation process — users can register as donors, find compatible donors by blood type, and get hospital/blood bank information. Built entirely on the frontend with a clean, accessible UI.',
            'features' => "Donor registration and profile pages\nBlood group filtering and search\nResponsive design for mobile & desktop\nClean and accessible user interface",
            'tech_stack' => 'HTML,CSS,JavaScript',
            'github_link' => 'https://github.com/hanshaj001/Blood_Donation_Project'
        ],
        [
            'project_number' => '02',
            'title' => 'Expense Tracker',
            'project_type' => 'Full Stack',
            'description' => 'A full-stack personal finance application to log daily income and expenses, categorise spending, and visualise financial trends. The backend is built with PHP and MySQL, offering secure user authentication, persistent data storage, and a real-time dashboard with spending summaries.',
            'features' => "User authentication (login/register)\nAdd, edit & delete income/expense records\nCategory-wise spending breakdown\nMySQL database for persistent storage\nDashboard with balance summary",
            'tech_stack' => 'PHP,MySQL,JavaScript,HTML,CSS',
            'github_link' => 'https://github.com/hanshaj001/expense_tracker'
        ]
    ];
}

// Include Header template
require_once '../includes/header.php';
?>

<!-- ── PAGE HERO ── -->
<section class="page-hero">
  <div class="section-label">My Work</div>
  <h1 class="section-title">Projects I've <em>Built</em></h1>
  <p>A showcase of what I've created — from idea to deployment.</p>
</section>

<!-- ── PROJECTS GRID ── -->
<section class="projects-section">
  <?php foreach ($projects as $proj): ?>
    <div class="project-card observe">
      <div class="project-header">
        <div>
          <div class="proj-number"><?php echo htmlspecialchars($proj['project_number']); ?></div>
          <h2><?php echo htmlspecialchars($proj['title']); ?></h2>
          <div class="proj-type">
            <span class="tag <?php echo ($proj['project_type'] === 'Frontend') ? 'tag-accent' : 'tag-green'; ?>">
              <?php echo htmlspecialchars($proj['project_type']); ?>
            </span>
          </div>
        </div>
        <div class="proj-links">
          <a href="<?php echo htmlspecialchars($proj['github_link']); ?>" target="_blank" class="btn btn-primary">GitHub →</a>
        </div>
      </div>
      
      <p class="proj-desc"><?php echo htmlspecialchars($proj['description']); ?></p>
      
      <?php if (!empty($proj['features'])): ?>
        <div class="proj-features">
          <h4>Key Features</h4>
          <ul>
            <?php 
            $features = explode("\n", trim($proj['features']));
            foreach ($features as $feature):
              if (trim($feature) === '') continue;
            ?>
              <li><?php echo htmlspecialchars(trim($feature)); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      
      <div class="proj-stack">
        <?php 
        $stack = explode(',', $proj['tech_stack']);
        foreach ($stack as $tech):
        ?>
          <span class="tag"><?php echo htmlspecialchars(trim($tech)); ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
</section>

<!-- CTA -->
<section class="proj-cta">
  <div class="proj-cta-inner observe">
    <h2 class="section-title">Have a project <em>in mind?</em></h2>
    <p>I'm open to freelance work and collaborations. Let's build something together!</p>
    <a href="contact.php" class="btn btn-accent">Get in Touch →</a>
  </div>
</section>

<?php
// Include Footer template
require_once '../includes/footer.php';
?>
