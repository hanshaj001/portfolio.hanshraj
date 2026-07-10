// js/form-validation.js — Contact form validation and AJAX handler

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

    // Prepare payload
    const formData = new FormData(form);
    formData.append('ajax', '1'); // Flag to indicate AJAX request to the backend

    // Update button visual state
    const originalBtnText = btn.innerHTML;
    btn.innerHTML = 'Sending... <span class="spinner"></span>';
    btn.disabled = true;

    try {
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
