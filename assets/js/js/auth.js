document.addEventListener('DOMContentLoaded', function() {

  // Initialize auth-related elements once header is loaded
  const headerObserver = new MutationObserver(function(mutations) {
    mutations.forEach(function(mutation) {
      if (mutation.addedNodes && mutation.addedNodes.length > 0) {
        // Check if our auth elements are now in the DOM
        if (document.getElementById('auth-links')) {
          console.log("Header elements detected, initializing auth");
          initializeAuth();
          headerObserver.disconnect(); // Stop observing once we've found and initialized
        }
      }
    });
  });

  // Start observing the target node for configured mutations
  headerObserver.observe(document.body, { childList: true, subtree: true });

  // Initialize auth right away if elements already exist
  if (document.getElementById('auth-links')) {
    console.log("Header elements already present, initializing auth");
    initializeAuth();
  }

  // Function to initialize auth-related elements and functionality
  function initializeAuth() {
    updateNavMenu();

    // Add event listener for logout button
    const logoutBtn = document.getElementById('logout-btn');
    if (logoutBtn) {
      logoutBtn.addEventListener('click', function(e) {
        e.preventDefault();
        logout();
      });
    }
  }

  // Check if current page requires authentication
  checkPageAccess();
});

// Function to check if user is logged in
function isLoggedIn() {
  return localStorage.getItem('userInfo') !== null;
}

// Function to check if user is admin
function isAdmin() {
  const userInfo = localStorage.getItem('userInfo');

  if (userInfo) {
    const user = JSON.parse(userInfo);
    return user.isAdmin;
  }

  return false;
}

// Function to get authentication token
function getAuthToken() {
  const userInfo = localStorage.getItem('userInfo');

  if (userInfo) {
    const user = JSON.parse(userInfo);
    return user.token;
  }

  return null;
}

// Function to update navigation menu based on authentication status
function updateNavMenu() {
  console.log("Updating nav menu");
  const authLinks = document.getElementById('auth-links');
  const userDropdown = document.getElementById('user-dropdown');

  if (!authLinks || !userDropdown) {
    console.log("Auth elements not found");
    return;
  }

  if (isLoggedIn()) {
    const userInfo = JSON.parse(localStorage.getItem('userInfo'));
    console.log("User is logged in:", userInfo.name);

    // Hide login/signup links
    authLinks.style.display = 'none';

    // Show user dropdown
    userDropdown.style.display = 'block';

    // Update username
    const usernameElement = document.getElementById('username');
    if (usernameElement) {
      usernameElement.textContent = userInfo.name;
    }

    // Show admin links if user is admin
    const adminLinks = document.querySelectorAll('.admin-link');
    if (userInfo.isAdmin) {
      adminLinks.forEach(link => {
        link.style.display = 'block';
      });
    } else {
      adminLinks.forEach(link => {
        link.style.display = 'none';
      });
    }
  } else {
    console.log("User is not logged in");
    // Show login/signup links
    authLinks.style.display = 'flex';

    // Hide user dropdown
    userDropdown.style.display = 'none';
  }
}

// Function to logout
function logout() {
  localStorage.removeItem('userInfo');
  window.location.href = '/index.php';
}

// Function to check if current page requires authentication
function checkPageAccess() {
  // Get current page path
  const path = window.location.pathname;

  // Pages that require authentication
  const authRequiredPages = [
    '/buy.php',
    '/sell.php',
    '/profile.php',
    '/my-listings.php'
  ];

  // Pages that require admin authentication
  const adminRequiredPages = [
    '/admin/dashboard.php'
  ];

  // Check if current page requires authentication
  const requiresAuth = authRequiredPages.some(page => path.includes(page));
  const requiresAdmin = adminRequiredPages.some(page => path.includes(page));

  // If page requires authentication and user is not logged in, redirect to login
  if (requiresAuth && !isLoggedIn()) {
    console.log("User is not logged in, redirecting to login");
    window.location.href = '/login.php?redirect=' + encodeURIComponent(path);
    return;
  }

  // If page requires admin and user is not admin, redirect to home
  if (requiresAdmin && !isAdmin()) {
    window.location.href = '/index.php';
    return;
  }
}

// Export functions for global use
window.isLoggedIn = isLoggedIn;
window.isAdmin = isAdmin;
window.getAuthToken = getAuthToken;
window.logout = logout;
window.updateNavMenu = updateNavMenu;
