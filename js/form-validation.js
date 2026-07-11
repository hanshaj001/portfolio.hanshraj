<<<<<<< HEAD
// js/form-validation.js — Contact form validation and frontend-only simulation handler
=======
// js/form-validation.js — Contact form validation and AJAX handler
>>>>>>> 228b36394277fd03aa67eff70b90d0a80fa0c62d

document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('contactForm');
  const btn = document.getElementById('sendBtn');
  const note = document.getElementById('formNote');

  if (!form || !btn || !note) return;

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    // Clear previous notices
    note.textContent = '';
    note.className = 'form-note';

    // Retrieve input values
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const subject = document.getElementById('subject').value.trim();
    const message = document.getElementById('message').value.trim();

    // Client-side validation checks
    if (name.length < 2) {
      showNotice('Please enter a valid name (at least 2 characters).', 'error');
      return;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      showNotice('Please enter a valid email address.', 'error');
      return;
    }

    if (subject.length < 3) {
      showNotice('Please enter a subject (at least 3 characters).', 'error');
      return;
    }

    if (message.length < 10) {
      showNotice('Please enter a descriptive message (at least 10 characters).', 'error');
      return;
    }

<<<<<<< HEAD
    // Update button visual state to simulate loading
=======
    // Prepare payload
    const formData = new FormData(form);
    formData.append('ajax', '1'); // Flag to indicate AJAX request to the backend

    // Update button visual state
>>>>>>> 228b36394277fd03aa67eff70b90d0a80fa0c62d
    const originalBtnText = btn.innerHTML;
    btn.innerHTML = 'Sending... <span class="spinner"></span>';
    btn.disabled = true;

    try {
<<<<<<< HEAD
      // Simulate network request latency of 800ms
      await new Promise(resolve => setTimeout(resolve, 800));

      // Save submission to localStorage for demonstration and debugging
      const submissions = JSON.parse(localStorage.getItem('contact_submissions') || '[]');
      const newSubmission = {
        name,
        email,
        subject,
        message,
        timestamp: new Date().toISOString()
      };
      submissions.push(newSubmission);
      localStorage.setItem('contact_submissions', JSON.stringify(submissions));

      // Show success message
      showNotice(`✓ Thank you, ${name}! Your message has been sent successfully.`, 'success');
      form.reset();
    } catch (error) {
      showNotice('Could not send message. Please try again.', 'error');
=======
      const response = await fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      if (!response.ok) {
        throw new Error('Network response was not ok');
      }

      const result = await response.json();

      if (result.success) {
        showNotice(result.message, 'success');
        form.reset();
      } else {
        showNotice(result.message || 'An error occurred. Please try again.', 'error');
      }
    } catch (error) {
      showNotice('Could not send message. Please check your internet connection and try again.', 'error');
>>>>>>> 228b36394277fd03aa67eff70b90d0a80fa0c62d
    } finally {
      // Re-enable button
      btn.innerHTML = originalBtnText;
      btn.disabled = false;
    }
  });

  // Helper to show status notices
  function showNotice(text, type) {
    note.textContent = text;
    if (type === 'success') {
      note.style.color = '#166534'; // Green color for success
      note.style.fontWeight = '600';
    } else {
      note.style.color = '#b91c1c'; // Red color for error
      note.style.fontWeight = '600';
    }
  }
});
