document.addEventListener('DOMContentLoaded', function() {
  // Check if user is logged in
  if (!isLoggedIn()) {
    document.getElementById('auth-message').classList.remove('hidden');
    return;
  }

  document.getElementById('profile-content').classList.remove('hidden');
  loadUserProfile();
  loadUserListings();

  // Handle tab switching
  const tabs = document.querySelectorAll('.profile-tab');
  tabs.forEach(tab => {
    tab.addEventListener('click', function() {
      // Remove active class from all tabs
      tabs.forEach(t => t.classList.remove('active'));

      // Add active class to clicked tab
      this.classList.add('active');

      // Hide all tab panes
      document.querySelectorAll('.tab-pane').forEach(pane => {
        pane.classList.remove('active');
      });

      // Show selected tab pane
      const tabName = this.getAttribute('data-tab');
      document.getElementById(`${tabName}-tab`).classList.add('active');
    });
  });

  // Handle profile form submission
  const profileForm = document.getElementById('profile-form');
  profileForm.addEventListener('submit', updateProfile);
});

async function loadUserProfile() {
  try {
    const userInfo = JSON.parse(localStorage.getItem('userInfo'));

    // Display user info from localStorage
    document.getElementById('user-name').textContent = userInfo.name;
    document.getElementById('user-email').textContent = userInfo.email;

    // Fill form fields
    document.getElementById('name').value = userInfo.name;
    document.getElementById('email').value = userInfo.email;

    // Get fresh user data from API
    const response = await fetch('/api/auth/profile', {
      headers: {
        'Authorization': `Bearer ${userInfo.token}`
      }
    });

    if (!response.ok) {
      throw new Error('Failed to fetch user profile');
    }

    const userData = await response.json();

    // Update UI with fresh data
    document.getElementById('user-name').textContent = userData.name;
    document.getElementById('user-email').textContent = userData.email;
    document.getElementById('name').value = userData.name;
    document.getElementById('email').value = userData.email;

  } catch (error) {
    console.error('Error loading user profile:', error);
    showAlert('Failed to load user profile. Please try again later.', 'danger');
  }
}

async function updateProfile(e) {
  e.preventDefault();

  const name = document.getElementById('name').value;
  const email = document.getElementById('email').value;
  const currentPassword = document.getElementById('current-password').value;
  const newPassword = document.getElementById('new-password').value;
  const confirmPassword = document.getElementById('confirm-password').value;

  // Basic validation
  if (newPassword !== confirmPassword) {
    showAlert('New passwords do not match', 'danger');
    return;
  }

  try {
    const userInfo = JSON.parse(localStorage.getItem('userInfo'));

    const requestBody = {
      name,
      email
    };

    if (newPassword) {
      requestBody.password = newPassword;
    }

    const response = await fetch('/api/users/profile', {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${userInfo.token}`
      },
      body: JSON.stringify(requestBody)
    });

    const data = await response.json();

    if (!response.ok) {
      throw new Error(data.message || 'Failed to update profile');
    }

    // Update localStorage with new user info
    userInfo.name = data.name;
    userInfo.email = data.email;
    localStorage.setItem('userInfo', JSON.stringify(userInfo));

    // Update displayed user info
    document.getElementById('user-name').textContent = data.name;
    document.getElementById('user-email').textContent = data.email;

    // Clear password fields
    document.getElementById('current-password').value = '';
    document.getElementById('new-password').value = '';
    document.getElementById('confirm-password').value = '';

    showAlert('Profile updated successfully', 'success');

  } catch (error) {
    console.error('Error updating profile:', error);
    showAlert(`Failed to update profile: ${error.message}`, 'danger');
  }
}

async function loadUserListings() {
  const listingsContainer = document.getElementById('my-listings');
  listingsContainer.innerHTML = `
    <div class="loading">
      <div class="spinner"></div>
      <p>Loading your listings...</p>
    </div>
  `;

  try {
    const userInfo = JSON.parse(localStorage.getItem('userInfo'));

    const response = await fetch('/api/cars/sell/user', {
      headers: {
        'Authorization': `Bearer ${userInfo.token}`
      }
    });

    if (!response.ok) {
      throw new Error('Failed to fetch your listings');
    }

    const listings = await response.json();

    if (listings.length === 0) {
      listingsContainer.innerHTML = `
        <div class="no-listings">
          <p>You don't have any car listings yet.</p>
          <a href="/sell.php" class="btn primary-btn">Sell Your Car</a>
        </div>
      `;
      return;
    }

    let listingsHTML = '<div class="listings-grid">';

    listings.forEach(listing => {
      const statusClass = listing.status === 'active' ? 'status-active' : 'status-sold';
      const statusText = listing.status === 'active' ? 'Active' : 'Sold';

      const imageUrl = listing.images && listing.images.length > 0
        ? listing.images[0]
        : '/images/car-placeholder.jpg';

      listingsHTML += `
        <div class="listing-card">
          <div class="listing-image">
            <img src="${imageUrl}" alt="${listing.make} ${listing.model}">
            <span class="listing-status ${statusClass}">${statusText}</span>
          </div>
          <div class="listing-details">
            <h4>${listing.make} ${listing.model} (${listing.year})</h4>
            <p class="listing-price">₹${listing.price.toLocaleString()}</p>
            <p class="listing-date">Listed on: ${new Date(listing.createdAt).toLocaleDateString()}</p>
            <div class="listing-actions">
              <button class="btn small-btn" onclick="viewListing('${listing._id}')">
                <i class="fas fa-eye"></i> View
              </button>
              ${listing.status === 'active' ? `
                <button class="btn small-btn" onclick="markAsSold('${listing._id}')">
                  <i class="fas fa-check-circle"></i> Mark as Sold
                </button>
              ` : ''}
              <button class="btn small-btn danger-btn" onclick="deleteListing('${listing._id}')">
                <i class="fas fa-trash"></i> Delete
              </button>
            </div>
          </div>
        </div>
      `;
    });

    listingsHTML += '</div>';
    listingsContainer.innerHTML = listingsHTML;

  } catch (error) {
    console.error('Error loading user listings:', error);
    listingsContainer.innerHTML = `
      <div class="alert alert-danger">
        <p>Failed to load your listings. Please try again later.</p>
        <p>Error: ${error.message}</p>
      </div>
    `;
  }
}

// Function to view a listing
window.viewListing = function(listingId) {
  // Redirect to car detail page
  window.location.href = `/car-detail.html?id=${listingId}`;
};

// Function to mark a listing as sold
window.markAsSold = async function(listingId) {
  if (!confirm('Are you sure you want to mark this car as sold?')) {
    return;
  }

  try {
    const userInfo = JSON.parse(localStorage.getItem('userInfo'));

    const response = await fetch(`/api/cars/sell/${listingId}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${userInfo.token}`
      },
      body: JSON.stringify({ status: 'sold' })
    });

    if (!response.ok) {
      throw new Error('Failed to update listing status');
    }

    showAlert('Listing has been marked as sold', 'success');
    loadUserListings(); // Refresh listings

  } catch (error) {
    console.error('Error updating listing:', error);
    showAlert(`Failed to update listing: ${error.message}`, 'danger');
  }
};

// Function to delete a listing
window.deleteListing = async function(listingId) {
  if (!confirm('Are you sure you want to delete this listing? This action cannot be undone.')) {
    return;
  }

  try {
    const userInfo = JSON.parse(localStorage.getItem('userInfo'));

    const response = await fetch(`/api/cars/sell/${listingId}`, {
      method: 'DELETE',
      headers: {
        'Authorization': `Bearer ${userInfo.token}`
      }
    });

    if (!response.ok) {
      throw new Error('Failed to delete listing');
    }

    showAlert('Listing has been deleted', 'success');
    loadUserListings(); // Refresh listings

  } catch (error) {
    console.error('Error deleting listing:', error);
    showAlert(`Failed to delete listing: ${error.message}`, 'danger');
  }
};

// Utility function to show alerts
function showAlert(message, type = 'info') {
  const alertsContainer = document.getElementById('alerts') || createAlertsContainer();

  const alert = document.createElement('div');
  alert.className = `alert alert-${type}`;
  alert.textContent = message;

  // Add close button
  const closeBtn = document.createElement('span');
  closeBtn.innerHTML = '&times;';
  closeBtn.className = 'close-alert';
  closeBtn.onclick = function() {
    alertsContainer.removeChild(alert);
  };

  alert.appendChild(closeBtn);
  alertsContainer.appendChild(alert);

  // Auto remove after 5 seconds
  setTimeout(() => {
    if (alertsContainer.contains(alert)) {
      alertsContainer.removeChild(alert);
    }
  }, 5000);
}

function createAlertsContainer() {
  const container = document.createElement('div');
  container.id = 'alerts';
  container.className = 'alerts-container';
  document.body.appendChild(container);
  return container;
}
