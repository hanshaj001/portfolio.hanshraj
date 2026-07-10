<?php
// pages/contact.php — Contact Page and Form Processing Handler

// 1. Process Form POST Submission (AJAX or direct POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize form inputs
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    // Server-side validation
    $errors = [];
    if (strlen($name) < 2) {
        $errors[] = "Name is too short (minimum 2 characters).";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }
    if (strlen($subject) < 3) {
        $errors[] = "Subject is too short (minimum 3 characters).";
    }
    if (strlen($message) < 10) {
        $errors[] = "Message is too short (minimum 10 characters).";
    }

    // Return validation errors if any
    if (!empty($errors)) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
        exit;
    }

    // Connect to database and insert submission
    require_once '../includes/db.php';
    $db = get_db_connection();
    $db_saved = false;

    if ($db) {
        try {
            $stmt = $db->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (:name, :email, :subject, :message)");
            $db_saved = $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':subject' => $subject,
                ':message' => $message
            ]);
        } catch (PDOException $e) {
            // Silently fall through to false, handled below
            $db_saved = false;
        }
    }

    // Send Email notification if enabled in config
    $email_sent = false;
    if (defined('SEND_EMAIL_NOTIFICATIONS') && SEND_EMAIL_NOTIFICATIONS) {
        $to = NOTIFICATION_RECEIVER;
        $email_subject = "Portfolio Contact Form: " . $subject;
        $email_body = "You have received a new contact submission from your portfolio website.\n\n" .
                      "Name: $name\n" .
                      "Email: $email\n" .
                      "Subject: $subject\n\n" .
                      "Message:\n$message\n";
        $headers = "From: no-reply@hanshraj.com.np\r\n" .
                   "Reply-To: $email\r\n" .
                   "X-Mailer: PHP/" . phpversion();
        $email_sent = @mail($to, $email_subject, $email_body, $headers);
    }

    // Return response JSON
    header('Content-Type: application/json');
    if ($db_saved) {
        echo json_encode([
            'success' => true, 
            'message' => '✓ Thank you, ' . htmlspecialchars($name) . '! Your message has been saved successfully.'
        ]);
    } else {
        // Safe mock setup success response if MySQL database connection is offline.
        // This allows developers to test form validation without a live MySQL instance.
        echo json_encode([
            'success' => true,
            'message' => '✓ Message validated! (Demo Mode: message validated, but MySQL is offline). Thank you, ' . htmlspecialchars($name) . '.'
        ]);
    }
    exit;
}

// 2. Render Page Markup
$current_page = 'contact';
$base_url = '../';
$page_title = 'Contact Me';
$page_desc = 'Get in touch with Hansh Raj Joshi. Send an email or connect on LinkedIn and GitHub for collaborations, projects, or job opportunities.';
$page_css = ['contact.css'];
$page_js = ['form-validation.js'];

// Include Header template
require_once '../includes/header.php';
?>

<!-- ── PAGE HERO ── -->
<section class="contact-hero">
  <div class="section-label">Let's Talk</div>
  <h1 class="section-title">Get In <em>Touch</em></h1>
  <p>Whether it's a project, collaboration, or just a hello — my inbox is always open.</p>
</section>

<!-- ── CONTACT LAYOUT ── -->
<section class="contact-layout">

  <!-- Info Column -->
  <div class="contact-info observe">
    <h3>Contact Information</h3>

    <div class="contact-item">
      <div class="ci-icon">✉️</div>
      <div>
        <div class="ci-label">Email</div>
        <a href="mailto:joshihanshraj635@gmail.com" class="ci-value">joshihanshraj635@gmail.com</a>
      </div>
    </div>

    <div class="contact-item">
      <div class="ci-icon">🔗</div>
      <div>
        <div class="ci-label">LinkedIn</div>
        <a href="https://www.linkedin.com/in/hansh-raj-joshi-356331326/" target="_blank" class="ci-value">hansh-raj-joshi</a>
      </div>
    </div>

    <div class="contact-item">
      <div class="ci-icon">🐙</div>
      <div>
        <div class="ci-label">GitHub</div>
        <a href="https://github.com/hanshaj001" target="_blank" class="ci-value">hanshaj001</a>
      </div>
    </div>

    <div class="contact-item">
      <div class="ci-icon">📍</div>
      <div>
        <div class="ci-label">Location</div>
        <span class="ci-value">Kathmandu, Nepal</span>
      </div>
    </div>

    <div class="availability">
      <span class="avail-dot"></span>
      Currently open to freelance & full-time opportunities
    </div>
  </div>

  <!-- Form Column -->
  <div class="contact-form-wrap observe">
    <h3>Send a Message</h3>
    
    <form id="contactForm" method="POST" action="contact.php" class="contact-form">
      <div class="form-row">
        <div class="form-group">
          <label for="name">Your Name</label>
          <input type="text" id="name" name="name" placeholder="e.g. Rohan Sharma" required />
        </div>
        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" placeholder="you@email.com" required />
        </div>
      </div>
      
      <div class="form-group">
        <label for="subject">Subject</label>
        <input type="text" id="subject" name="subject" placeholder="Project inquiry, collaboration, etc." required />
      </div>
      
      <div class="form-group">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="5" placeholder="Tell me about your project or just say hello..." required></textarea>
      </div>
      
      <button type="submit" class="btn btn-primary" id="sendBtn">
        Send Message →
      </button>
      
      <div class="form-note" id="formNote"></div>
    </form>
  </div>

</section>

<?php
// Include Footer template
require_once '../includes/footer.php';
?>
