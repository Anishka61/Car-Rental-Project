document.addEventListener('DOMContentLoaded', function() {
  const signupForm = document.getElementById('signup-form');
  const errorMessageDiv = document.getElementById('error-message');

  // Check if user is already logged in
  const userInfo = localStorage.getItem('userInfo');
  if (userInfo) {
    window.location.href = '/index.php'; // Redirect to home if already logged in
  }

  signupForm.addEventListener('submit', async function(event) {
    event.preventDefault();

    // Get form values
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm-password').value;

    // Basic validation
    if (!name || !email || !password || !confirmPassword) {
      showError('Please fill in all fields');
      return;
    }

    if (password !== confirmPassword) {
      showError('Passwords do not match');
      return;
    }

    try {
      const response = await fetch('/api/auth/register', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          name,
          email,
          password,
        }),
      });

      const data = await response.json();

      if (!response.ok) {
        throw new Error(data.message || 'Registration failed');
      }

      // Save user info and token to localStorage
      localStorage.setItem('userInfo', JSON.stringify(data));

      // Check for redirect parameter in URL
      const urlParams = new URLSearchParams(window.location.search);
      const redirectUrl = urlParams.get('redirect');

      if (redirectUrl) {
        window.location.href = redirectUrl;
      } else {
        // Show success message and redirect
        alert('Registration successful!');
        window.location.href = '/index.php';
      }

    } catch (error) {
      showError(error.message);
    }
  });

  function showError(message) {
    errorMessageDiv.textContent = message;
    errorMessageDiv.style.display = 'block';
  }
});
