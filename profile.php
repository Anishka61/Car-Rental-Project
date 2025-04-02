<?php
$page_title = 'My Profile - CaroCrate';
$additional_css = ['/assets/css/custom.css'];
$additional_js = ['/assets/js/auth.js', '/assets/js/profile.js'];
include 'includes/header.php';
?>


    <!-- Header will be loaded here -->

    <div class="profile-container">
               
        <div id="profile-content" class="hidden">
            <div class="profile-header">
                <div class="profile-image">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="profile-name">
                    <h2 id="user-name">User Name</h2>
                    <p id="user-email">user@example.com</p>
                </div>
            </div>
            
            <div class="profile-tabs">
                <div class="profile-tab active" data-tab="listings">My Listings</div>
            </div>
            
            <div class="tab-content">
                <!-- My Listings Tab -->
                <div id="listings-tab" class="tab-pane active">
                    <h3>My Car Listings</h3>
                    
                    <div id="my-listings">
                        <div class="loading">
                            <div class="spinner"></div>
                            <p>Loading your listings...</p>
                        </div>
                    </div>
                </div>
                
                <!-- Account Settings Tab -->
                            </div>
        </div>
    </div>

    <!-- Footer will be loaded here -->

    <script src="/js/auth.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Load header and footer
            fetch('/partials/header.html')
                .then(response => response.text())
                .then(data => {
                    document.getElementById('header-container').innerHTML = data;
                });
                
            fetch('/partials/footer.html')
                .then(response => response.text())
                .then(data => {
                    document.getElementById('footer-container').innerHTML = data;
                });
            
            // Check if user is logged in
            const authMessage = document.getElementById('auth-message');
            const profileContent = document.getElementById('profile-content');
            
            if (!isLoggedIn()) {
                authMessage.classList.remove('hidden');
                return;
            } else {
                profileContent.classList.remove('hidden');
                loadUserProfile();
                loadUserListings();
            }
            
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
            profileForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const name = document.getElementById('name').value;
                const email = document.getElementById('email').value;
                const currentPassword = document.getElementById('current-password').value;
                const newPassword = document.getElementById('new-password').value;
                const confirmPassword = document.getElementById('confirm-password').value;
                
                // Basic validation
                if (newPassword !== confirmPassword) {
                    alert('New passwords do not match');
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
                    
                    alert('Profile updated successfully');
                    
                } catch (error) {
                    console.error('Error updating profile:', error);
                    alert(`Failed to update profile: ${error.message}`);
                }
            });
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
            }
        }
        
        async function loadUserListings() {
            const listingsContainer = document.getElementById('my-listings');
            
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
                    const statusClass = {
                        'pending': 'status-pending',
                        'approved': 'status-approved',
                        'rejected': 'status-rejected',
                        'sold': 'status-sold'
                    }[listing.status];
                    
                    const statusText = {
                        'pending': 'Pending Approval',
                        'approved': 'Approved',
                        'rejected': 'Rejected',
                        'sold': 'Sold'
                    }[listing.status];
                    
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
                                    <button class="btn small-btn ${listing.status === 'approved' ? '' : 'disabled'}" 
                                            onclick="markAsSold('${listing._id}')"
                                            ${listing.status !== 'approved' ? 'disabled' : ''}>
                                        <i class="fas fa-check-circle"></i> Mark as Sold
                                    </button>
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
                
                alert('Listing has been marked as sold');
                loadUserListings(); // Refresh listings
                
            } catch (error) {
                console.error('Error updating listing:', error);
                alert(`Failed to update listing: ${error.message}`);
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
                
                alert('Listing has been deleted');
                loadUserListings(); // Refresh listings
                
            } catch (error) {
                console.error('Error deleting listing:', error);
                alert(`Failed to delete listing: ${error.message}`);
            }
        };
    </script>

<?php include 'includes/footer.php'; ?>
