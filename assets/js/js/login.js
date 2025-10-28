document.addEventListener('DOMContentLoaded', function() {
  const loginForm = document.getElementById('login-form');
  const errorMessageDiv = document.getElementById('error-message');

  // Check if user is already logged in
  const userInfo = localStorage.getItem('userInfo');
  if (userInfo) {
    redirectAfterLogin(); // Redirect to home if already logged in
  }

  loginForm.addEventListener('submit', async function(event) {
    event.preventDefault();

    // Get form values
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    // Basic validation
    if (!email || !password) {
      showError('Please fill in all fields');
      return;
    }

    try {
      const response = await fetch('/api/auth/login', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          email,
          password,
        }),
      });

      const data = await response.json();

      if (!response.ok) {
        throw new Error(data.message || 'Invalid email or password');
      }

      // Save user info and token to localStorage
      localStorage.setItem('userInfo', JSON.stringify(data));

      // Redirect to home page or original destination
      redirectAfterLogin();

    } catch (error) {
      showError(error.message);
    }
  });

  function showError(message) {
    errorMessageDiv.textContent = message;
    errorMessageDiv.style.display = 'block';
  }

  function redirectAfterLogin() {
    // Check for redirect parameter in URL
    const urlParams = new URLSearchParams(window.location.search);
    const redirectUrl = urlParams.get('redirect');

    if (redirectUrl) {
      window.location.href = redirectUrl;
    } else {
      window.location.href = '/index.php';
    }
  }
});
