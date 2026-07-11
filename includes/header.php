<?php
// includes/header.php — Shared header file

// Fallback logic for base URL pathing
if (!isset($base_url)) {
    $base_url = './';
}

// Locate and load credentials
$config_path = dirname(__DIR__) . '/config/config.php';
if (file_exists($config_path)) {
    require_once $config_path;
}

$site_name = defined('SITE_NAME') ? SITE_NAME : 'Hansh Raj Joshi';
$site_title = defined('SITE_TITLE') ? SITE_TITLE : 'Hansh Raj Joshi — Software Developer';
$current_page = isset($current_page) ? $current_page : 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . " | " . htmlspecialchars($site_name) : htmlspecialchars($site_title); ?></title>
  <meta name="description" content="<?php echo isset($page_desc) ? htmlspecialchars($page_desc) : "Portfolio of Hansh Raj Joshi, Software Developer based in Kathmandu, Nepal."; ?>" />
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&display=swap" rel="stylesheet">
  
  <!-- CSS Stylesheets -->
  <link rel="stylesheet" href="<?php echo $base_url; ?>styles/variables.css" />
  <link rel="stylesheet" href="<?php echo $base_url; ?>styles/main.css" />
  
  <?php if (isset($page_css) && is_array($page_css)): ?>
    <?php foreach ($page_css as $css_file): ?>
      <link rel="stylesheet" href="<?php echo $base_url; ?>styles/<?php echo htmlspecialchars($css_file); ?>" />
    <?php endforeach; ?>
  <?php endif; ?>
</head>
<body>

<!-- ── NAV ── -->
<nav>
  <a class="nav-logo" href="<?php echo $base_url; ?>index.php">
    <span>H</span> <?php echo htmlspecialchars($site_name); ?>
  </a>
  <ul class="nav-links">
    <li><a href="<?php echo $base_url; ?>index.php" class="<?php echo ($current_page === 'home') ? 'active' : ''; ?>">Home</a></li>
    <li><a href="<?php echo $base_url; ?>pages/about.php" class="<?php echo ($current_page === 'about') ? 'active' : ''; ?>">About</a></li>
    <li><a href="<?php echo $base_url; ?>pages/projects.php" class="<?php echo ($current_page === 'projects') ? 'active' : ''; ?>">Projects</a></li>
    <li><a href="<?php echo $base_url; ?>pages/certificates.php" class="<?php echo ($current_page === 'certificates') ? 'active' : ''; ?>">Certificates</a></li>
    <li><a href="<?php echo $base_url; ?>pages/skills.php" class="<?php echo ($current_page === 'skills') ? 'active' : ''; ?>">Skills</a></li>
    <li><a href="<?php echo $base_url; ?>pages/contact.php" class="<?php echo ($current_page === 'contact') ? 'active' : ''; ?>">Contact</a></li>
  </ul>
  <a class="nav-cta" href="<?php echo $base_url; ?>pages/contact.php">Hire Me</a>
  <button class="hamburger" aria-label="Toggle menu">
    <span></span><span></span><span></span>
  </button>
</nav>

<div class="page-wrapper">
