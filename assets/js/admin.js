// Admin Dashboard Functions

// Car Management Functions
async function viewCar(carId) {
  window.open(`/car-detail.html?id=${carId}`, '_blank');
}

async function editCar(carId) {
  try {
    const userInfo = JSON.parse(localStorage.getItem('userInfo'));

    // Fetch car details
    const response = await fetch(`/api/cars/${carId}`, {
      headers: {
        'Authorization': `Bearer ${userInfo.token}`
      }
    });

    if (!response.ok) {
      throw new Error('Failed to fetch car details');
    }

    const car = await response.json();

    // Populate edit form with car data
    document.getElementById('brand').value = car.brand;
    document.getElementById('model').value = car.model;
    document.getElementById('year').value = car.year;
    document.getElementById('price').value = car.price;
    document.getElementById('transmission').value = car.transmission;
    document.getElementById('fuelType').value = car.fuelType;
    document.getElementById('mileage').value = car.mileage;
    document.getElementById('engine').value = car.engine;
    document.getElementById('color').value = car.color;
    document.getElementById('seatingCapacity').value = car.seatingCapacity;
    document.getElementById('description').value = car.description;
    document.getElementById('features').value = car.features ? car.features.join(', ') : '';
    document.getElementById('category').value = car.category;
    document.getElementById('isFeatured').checked = car.isFeatured;

    // Change form submission handler to update car
    const form = document.getElementById('add-car-form');
    form.onsubmit = async (e) => {
      e.preventDefault();
      await updateCar(carId, form);
    };

    // Change modal title
    const modalTitle = document.querySelector('#add-car-modal h2');
    modalTitle.textContent = 'Edit Car';

    // Change submit button text
    const submitButton = form.querySelector('button[type="submit"]');
    submitButton.textContent = 'Update Car';

    // Show modal
    document.getElementById('add-car-modal').style.display = 'block';

  } catch (error) {
    console.error('Error preparing car edit:', error);
    alert(`Failed to load car details: ${error.message}`);
  }
}

async function updateCar(carId, form) {
  try {
    const userInfo = JSON.parse(localStorage.getItem('userInfo'));
    const formData = new FormData(form);

    // Convert features string to array
    if (formData.get('features')) {
      const featuresArray = formData.get('features')
        .split(',')
        .map(feature => feature.trim())
        .filter(feature => feature);

      formData.delete('features');
      featuresArray.forEach(feature => {
        formData.append('features', feature);
      });
    }

    const response = await fetch(`/api/cars/${carId}`, {
      method: 'PUT',
      headers: {
        'Authorization': `Bearer ${userInfo.token}`
      },
      body: formData
    });

    if (!response.ok) {
      const errorData = await response.json();
      throw new Error(errorData.message || 'Failed to update car');
    }

    alert('Car updated successfully');
    document.getElementById('add-car-modal').style.display = 'none';

    // Reset form and handlers
    resetCarForm();

    // Reload cars data
    loadCars();

  } catch (error) {
    console.error('Error updating car:', error);
    alert(`Failed to update car: ${error.message}`);
  }
}

function resetCarForm() {
  const form = document.getElementById('add-car-form');
  form.reset();

  // Reset form submission handler
  form.onsubmit = async (e) => {
    e.preventDefault();

    const formData = new FormData(form);

    // Convert features string to array
    if (formData.get('features')) {
      const featuresArray = formData.get('features')
        .split(',')
        .map(feature => feature.trim())
        .filter(feature => feature);

      formData.delete('features');
      featuresArray.forEach(feature => {
        formData.append('features', feature);
      });
    }

    try {
      const userInfo = JSON.parse(localStorage.getItem('userInfo'));

      const response = await fetch('/api/cars', {
        method: 'POST',
        headers: {
          'Authorization': `Bearer ${userInfo.token}`
        },
        body: formData
      });

      if (!response.ok) {
        const errorData = await response.json();
        throw new Error(errorData.message || 'Failed to add car');
      }

      alert('Car added successfully');
      document.getElementById('add-car-modal').style.display = 'none';
      form.reset();

      // Reload cars data
      loadCars();
      loadDashboardData();

    } catch (error) {
      console.error('Error adding car:', error);
      alert(`Failed to add car: ${error.message}`);
    }
  };

  // Reset modal title
  const modalTitle = document.querySelector('#add-car-modal h2');
  modalTitle.textContent = 'Add New Car';

  // Reset submit button text
  const submitButton = form.querySelector('button[type="submit"]');
  submitButton.textContent = 'Add Car';
}

async function deleteCar(carId) {
  if (!confirm('Are you sure you want to delete this car? This action cannot be undone.')) {
    return;
  }

  try {
    const userInfo = JSON.parse(localStorage.getItem('userInfo'));

    const response = await fetch(`/api/cars/${carId}`, {
      method: 'DELETE',
      headers: {
        'Authorization': `Bearer ${userInfo.token}`
      }
    });

    if (!response.ok) {
      throw new Error('Failed to delete car');
    }

    alert('Car deleted successfully');
    loadCars();
    loadDashboardData();

  } catch (error) {
    console.error('Error deleting car:', error);
    alert(`Failed to delete car: ${error.message}`);
  }
}

// Listing Management Functions
async function viewListing(listingId) {
  try {
    const userInfo = JSON.parse(localStorage.getItem('userInfo'));

    const response = await fetch(`/api/cars/sell/${listingId}`, {
      headers: {
        'Authorization': `Bearer ${userInfo.token}`
      }
    });

    if (!response.ok) {
      throw new Error('Failed to fetch listing details');
    }

    const listing = await response.json();

    // Create modal to display listing details
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.id = 'listing-view-modal';
    modal.style.display = 'block';

    let imagesHTML = '';
    if (listing.images && listing.images.length > 0) {
      imagesHTML = `
        <div class="listing-images">
          <img src="${listing.images[0]}" alt="${listing.make} ${listing.model}" class="main-image">
          <div class="thumbnail-images">
            ${listing.images.map(image => `<img src="${image}" alt="Thumbnail" class="thumbnail">`).join('')}
          </div>
        </div>
      `;
    }

    let featuresHTML = '';
    if (listing.features && listing.features.length > 0) {
      featuresHTML = `
        <div class="listing-features">
          <h4>Features:</h4>
          <ul>
            ${listing.features.map(feature => `<li>${feature}</li>`).join('')}
          </ul>
        </div>
      `;
    }

    modal.innerHTML = `
      <div class="modal-content large-modal">
        <span class="close">&times;</span>
        <h2>${listing.make} ${listing.model} (${listing.year})</h2>
        
        ${imagesHTML}
        
        <div class="listing-details">
          <div class="listing-info">
            <p><strong>Price:</strong> ₹${listing.price.toLocaleString()}</p>
            <p><strong>Mileage:</strong> ${listing.mileage} km</p>
            <p><strong>Year:</strong> ${listing.year}</p>
            <p><strong>Status:</strong> <span class="status-badge status-${listing.status}">${listing.status}</span></p>
            <p><strong>Contact:</strong> ${listing.contact}</p>
            <p><strong>Listed on:</strong> ${new Date(listing.createdAt).toLocaleDateString()}</p>
          </div>
          
          <div class="listing-owner">
            <h4>Owner Information:</h4>
            <p><strong>Name:</strong> ${listing.owner?.name || 'Unknown'}</p>
            <p><strong>Email:</strong> ${listing.owner?.email || 'Unknown'}</p>
          </div>
          
          <div class="listing-description">
            <h4>Description:</h4>
            <p>${listing.description}</p>
          </div>
          
          ${featuresHTML}
        </div>
        
        ${listing.status === 'pending' ? `
          <div class="listing-actions">
            <button class="btn success-btn" onclick="approveRequest('${listing._id}', true)">
              <i class="fas fa-check"></i> Approve Listing
            </button>
            <button class="btn danger-btn" onclick="rejectRequest('${listing._id}', true)">
              <i class="fas fa-times"></i> Reject Listing
            </button>
          </div>
        ` : ''}
      </div>
    `;

    document.body.appendChild(modal);

    // Close modal functionality
    const closeBtn = modal.querySelector('.close');
    closeBtn.addEventListener('click', function() {
      document.body.removeChild(modal);
    });

    window.addEventListener('click', function(event) {
      if (event.target === modal) {
        document.body.removeChild(modal);
      }
    });

  } catch (error) {
    console.error('Error viewing listing:', error);
    alert(`Failed to load listing details: ${error.message}`);
  }
}

async function approveRequest(listingId, closeModal = false) {
  if (!confirm('Are you sure you want to approve this listing?')) {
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
      body: JSON.stringify({ status: 'approved' })
    });

    if (!response.ok) {
      throw new Error('Failed to approve listing');
    }

    alert('Listing approved successfully');

    if (closeModal) {
      const modal = document.getElementById('listing-view-modal');
      if (modal) {
        document.body.removeChild(modal);
      }
    }

    loadListings();
    loadDashboardData();

  } catch (error) {
    console.error('Error approving listing:', error);
    alert(`Failed to approve listing: ${error.message}`);
  }
}

async function rejectRequest(listingId, closeModal = false) {
  if (!confirm('Are you sure you want to reject this listing?')) {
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
      body: JSON.stringify({ status: 'rejected' })
    });

    if (!response.ok) {
      throw new Error('Failed to reject listing');
    }

    alert('Listing rejected successfully');

    if (closeModal) {
      const modal = document.getElementById('listing-view-modal');
      if (modal) {
        document.body.removeChild(modal);
      }
    }

    loadListings();
    loadDashboardData();

  } catch (error) {
    console.error('Error rejecting listing:', error);
    alert(`Failed to reject listing: ${error.message}`);
  }
}

// User Management Functions
async function loadUsers(page = 1) {
  const container = document.getElementById('users-table-container');
  const pagination = document.getElementById('users-pagination');

  container.innerHTML = `
    <div class="loading">
      <div class="spinner"></div>
      <p>Loading users...</p>
    </div>
  `;

  try {
    const userInfo = JSON.parse(localStorage.getItem('userInfo'));
    const search = document.getElementById('user-search').value || '';
    const role = document.getElementById('user-role-filter').value || '';

    const response = await fetch(`/api/users?pageNumber=${page}&keyword=${search}&role=${role}`, {
      headers: {
        'Authorization': `Bearer ${userInfo.token}`
      }
    });

    if (!response.ok) {
      throw new Error('Failed to load users');
    }

    const data = await response.json();

    if (data.users.length === 0) {
      container.innerHTML = '<p>No users found</p>';
      pagination.innerHTML = '';
      return;
    }

    let usersHTML = `
      <table class="data-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Joined</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
    `;

    data.users.forEach(user => {
      const date = new Date(user.createdAt).toLocaleDateString();
      const currentUser = JSON.parse(localStorage.getItem('userInfo'));
      const isCurrentUser = user._id === currentUser._id;

      usersHTML += `
        <tr>
          <td>${user.name}</td>
          <td>${user.email}</td>
          <td>${user.isAdmin ? 'Admin' : 'User'}</td>
          <td>${date}</td>
          <td>
            <div class="action-buttons">
              <button class="btn icon-btn" onclick="viewUserDetails('${user._id}')">
                <i class="fas fa-eye"></i>
              </button>
              <button class="btn icon-btn" onclick="editUserRole('${user._id}', ${user.isAdmin})">
                <i class="fas fa-user-shield"></i>
              </button>
              <button class="btn icon-btn danger-btn" onclick="deleteUser('${user._id}')" ${isCurrentUser ? 'disabled' : ''}>
                <i class="fas fa-trash"></i>
              </button>
            </div>
          </td>
        </tr>
      `;
    });

    usersHTML += '</tbody></table>';
    container.innerHTML = usersHTML;

    // Set up pagination
    let paginationHTML = '';

    if (data.pages > 1) {
      paginationHTML += `
        <button 
          ${data.page === 1 ? 'disabled' : ''} 
          onclick="loadUsers(${data.page - 1})">
          Previous
        </button>
      `;

      for (let i = 1; i <= data.pages; i++) {
        paginationHTML += `
          <button 
            class="${i === data.page ? 'active' : ''}" 
            onclick="loadUsers(${i})">
            ${i}
          </button>
        `;
      }

      paginationHTML += `
        <button 
          ${data.page === data.pages ? 'disabled' : ''} 
          onclick="loadUsers(${data.page + 1})">
          Next
        </button>
      `;
    }

    pagination.innerHTML = paginationHTML;

  } catch (error) {
    console.error('Error loading users:', error);
    container.innerHTML = '<p>Failed to load users</p>';
  }
}

async function viewUserDetails(userId) {
  try {
    const userInfo = JSON.parse(localStorage.getItem('userInfo'));

    const response = await fetch(`/api/users/${userId}`, {
      headers: {
        'Authorization': `Bearer ${userInfo.token}`
      }
    });

    if (!response.ok) {
      throw new Error('Failed to fetch user details');
    }

    const user = await response.json();

    // Create modal to display user details
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.id = 'user-view-modal';
    modal.style.display = 'block';

    modal.innerHTML = `
      <div class="modal-content">
        <span class="close">&times;</span>
        <h2>User Details</h2>
        
        <div class="user-profile">
          <div class="profile-header">
            <div class="profile-image">
              <i class="fas fa-user-circle"></i>
            </div>
            <div class="profile-info">
              <h3>${user.name}</h3>
              <p>${user.email}</p>
              <p class="user-role">${user.isAdmin ? 'Administrator' : 'Regular User'}</p>
            </div>
          </div>
          
          <div class="profile-details">
            <p><strong>User ID:</strong> ${user._id}</p>
            <p><strong>Joined:</strong> ${new Date(user.createdAt).toLocaleString()}</p>
            <p><strong>Last Updated:</strong> ${new Date(user.updatedAt).toLocaleString()}</p>
          </div>
          
          <div class="profile-actions">
            <button class="btn primary-btn" onclick="editUserRole('${user._id}', ${user.isAdmin}, true)">
              ${user.isAdmin ? 'Remove Admin Role' : 'Make Admin'}
            </button>
            
            ${user._id !== userInfo._id ? `
              <button class="btn danger-btn" onclick="deleteUser('${user._id}', true)">
                Delete User
              </button>
            ` : ''}
          </div>
        </div>
      </div>
    `;

    document.body.appendChild(modal);

    // Close modal functionality
    const closeBtn = modal.querySelector('.close');
    closeBtn.addEventListener('click', function() {
      document.body.removeChild(modal);
    });

    window.addEventListener('click', function(event) {
      if (event.target === modal) {
        document.body.removeChild(modal);
      }
    });

  } catch (error) {
    console.error('Error viewing user details:', error);
    alert(`Failed to load user details: ${error.message}`);
  }
}

async function editUserRole(userId, isCurrentlyAdmin, closeModal = false) {
  const newRole = isCurrentlyAdmin ? 'regular user' : 'administrator';

  if (!confirm(`Are you sure you want to change this user's role to ${newRole}?`)) {
    return;
  }

  try {
    const userInfo = JSON.parse(localStorage.getItem('userInfo'));

    const response = await fetch(`/api/users/${userId}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${userInfo.token}`
      },
      body: JSON.stringify({ isAdmin: !isCurrentlyAdmin })
    });

    if (!response.ok) {
      throw new Error('Failed to update user role');
    }

    alert('User role updated successfully');

    if (closeModal) {
      const modal = document.getElementById('user-view-modal');
      if (modal) {
        document.body.removeChild(modal);
      }
    }

    loadUsers();

  } catch (error) {
    console.error('Error updating user role:', error);
    alert(`Failed to update user role: ${error.message}`);
  }
}

async function deleteUser(userId, closeModal = false) {
  if (!confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
    return;
  }

  try {
    const userInfo = JSON.parse(localStorage.getItem('userInfo'));

    if (userId === userInfo._id) {
      alert('You cannot delete your own account from here.');
      return;
    }

    const response = await fetch(`/api/users/${userId}`, {
      method: 'DELETE',
      headers: {
        'Authorization': `Bearer ${userInfo.token}`
      }
    });

    if (!response.ok) {
      throw new Error('Failed to delete user');
    }

    alert('User deleted successfully');

    if (closeModal) {
      const modal = document.getElementById('user-view-modal');
      if (modal) {
        document.body.removeChild(modal);
      }
    }

    loadUsers();
    loadDashboardData();

  } catch (error) {
    console.error('Error deleting user:', error);
    alert(`Failed to delete user: ${error.message}`);
  }
}

// Set up search and filter event listeners
document.addEventListener('DOMContentLoaded', function() {
  // Car search and filter
  const carSearch = document.getElementById('car-search');
  const carCategoryFilter = document.getElementById('car-category-filter');

  if (carSearch) {
    carSearch.addEventListener('keyup', function(e) {
      if (e.key === 'Enter') {
        loadCars();
      }
    });
  }

  if (carCategoryFilter) {
    carCategoryFilter.addEventListener('change', loadCars);
  }

  // Listing search and filter
  const listingSearch = document.getElementById('listing-search');
  const listingStatusFilter = document.getElementById('listing-status-filter');

  if (listingSearch) {
    listingSearch.addEventListener('keyup', function(e) {
      if (e.key === 'Enter') {
        loadListings();
      }
    });
  }

  if (listingStatusFilter) {
    listingStatusFilter.addEventListener('change', loadListings);
  }

  // User search and filter
  const userSearch = document.getElementById('user-search');
  const userRoleFilter = document.getElementById('user-role-filter');

  if (userSearch) {
    userSearch.addEventListener('keyup', function(e) {
      if (e.key === 'Enter') {
        loadUsers();
      }
    });
  }

  if (userRoleFilter) {
    userRoleFilter.addEventListener('change', loadUsers);
  }
});
