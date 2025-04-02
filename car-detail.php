<?php

$page_title = 'Car Details - CaroCrate';
$additional_css = [
    '/css/car_website.css',
    '/css/custom.css',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css'
];
$additional_js = ['/js/auth.js'];

include 'includes/header.php';

// Get car ID from URL
$carId = $_GET['id'] ?? null;
$isUserListing = isset($_GET['type']) && $_GET['type'] === 'user';
?>

<div class="car-detail-container">
    <div id="car-detail-content">
        <?php if (empty($carId)): ?>
            <div class="alert alert-danger">
                <p>No car ID provided. Please go back to the <a href="/buy.php">car listings</a>.</p>
            </div>
        <?php else: ?>
            <!-- Loading Spinner (hidden by default, shown via JS) -->
            <div id="loading" class="loading" style="display: none;">
                <div class="spinner"></div>
                <p>Loading car details...</p>
            </div>
            
            <!-- Car Details will be loaded here via JavaScript -->
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const carId = '<?php echo $carId; ?>';
    const isUserListing = <?php echo $isUserListing ? 'true' : 'false'; ?>;
    
    if (carId) {
        loadCarDetails(carId, isUserListing);
    }
});

async function loadCarDetails(carId, isUserListing) {
    const loading = document.getElementById('loading');
    const contentDiv = document.getElementById('car-detail-content');
    
    loading.style.display = 'block';
    
    try {
        const endpoint = `/controllers/car_listing_controller.php?id=${carId}&action=get${
            isUserListing ? '&user_listing=true' : ''
        }`;
        
        const response = await fetch(endpoint);
        const car = await response.json();
        
        if (!response.ok) {
            throw new Error(car.message || 'Failed to load car details');
        }
        
        // Update page title
        document.title = `${ car.make } ${car.model} - CaroCrate`;
        
        // Hide loading spinner
        loading.style.display = 'none';
        
        // Car details HTML
        let carImagesHTML = '';
        let thumbnailsHTML = '';
        
        if (car.images && car.images.length > 0) {
            carImagesHTML = `<img src="${car.images[0]}" alt="${ car.make} ${car.model}" class="car-detail-main-image" id="main-image">`;
            
            thumbnailsHTML = '<div class="car-detail-thumbnails">';
            car.images.forEach((image, index) => {
                thumbnailsHTML += `
                    <img src="${image}" alt="Thumbnail ${index + 1}" 
                        class="car-detail-thumbnail ${index === 0 ? 'active' : ''}" 
                        onclick="changeMainImage('${image}', this)">
                `;
            });
            thumbnailsHTML += '</div>';
        } else {
            carImagesHTML = `<img src="/images/car-placeholder.jpg" alt="${car.make} ${car.model}" class="car-detail-main-image">`;
        }
        
        let featuresHTML = '';
        if (car.features && car.features.length > 0) {
            featuresHTML = '<h3>Features</h3><ul>';
            car.features.forEach(feature => {
                featuresHTML += `<li><i class="fas fa-check"></i> ${feature}</li>`;
            });
            featuresHTML += '</ul>';
        }
        
        // Build specifications list based on what data is available
        let specsHTML = '';
        const specs = [
            { name: 'Brand', value: car.make },
            { name: 'Model', value: car.model },
            { name: 'Year', value: car.year },
            { name: 'Mileage', value: isUserListing ? `${car.mileage} km` : `${car.mileage} kmpl` },
            { name: 'Transmission', value: car.transmission },
            { name: 'Fuel Type', value: car.fuelType },
            { name: 'Engine', value: car.engine },
            { name: 'Color', value: car.color },
            { name: 'Seating Capacity', value: car.seatingCapacity ? `${car.seatingCapacity} People` : '' }
        ].filter(spec => spec.value); // Only show specs with values
        
        specsHTML = '<ul class="spec-list">';
        specs.forEach(spec => {
            specsHTML += `
                <li>
                    <span class="spec-name">${spec.name}</span>
                    <span class="spec-value">${spec.value}</span>
                </li>
            `;
        });
        specsHTML += '</ul>';
        
        // Contact info for user listings
        let contactHTML = '';
        if (isUserListing && car.contact) {
            contactHTML = `
                <div class="seller-contact">
                    <h3>Contact Seller</h3>
                    <p><i class="fas fa-phone"></i> ${car.contact}</p>
                    <button onclick="window.location.href='mailto:${car.contact}?subject=Inquiry about ${car.make} ${car.model}'">
                        <i class="fas fa-envelope"></i> Email Seller
                    </button>
                </div>
            `;
        } else {
            contactHTML = `
                <div class="car-detail-contact">
                    <h3>Interested in this car?</h3>
                    <p>Fill the form below and we'll get back to you shortly.</p>
                    
                    <form class="contact-form" id="contact-form">
                        <input type="text" name="name" placeholder="Your Name" required>
                        <input type="email" name="email" placeholder="Your Email" required>
                        <input type="tel" name="phone" placeholder="Your Phone Number" required>
                        <textarea name="message" placeholder="Your Message" rows="4" required></textarea>
                        <button type="submit">Send Inquiry</button>
                    </form>
                </div>
            `;
        }
        
        contentDiv.innerHTML = `
            <div class="car-detail-header">
                <div class="car-detail-title">
                    <h1>${ car.make} ${car.model} (${car.year})</h1>
                </div>
                <div class="car-detail-price">
                    ₹${car.price.toLocaleString()}
                </div>
            </div>
            
            <div class="car-detail-gallery">
                ${carImagesHTML}
                ${thumbnailsHTML}
            </div>
            
            <div class="car-detail-content">
                <div class="car-detail-info">
                    <h3>Description</h3>
                    <p>${car.description || 'No description available.'}</p>
                    
                    ${featuresHTML}
                </div>
                
                <div class="car-detail-sidebar">
                    <div class="car-detail-specs">
                        <h3>Specifications</h3>
                        ${specsHTML}
                    </div>
                    
                    ${contactHTML}
                </div>
            </div>
        `;
        
        // Add event listener for contact form
        const contactForm = document.getElementById('contact-form');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Thank you for your inquiry! We will contact you soon.');
                this.reset();
            });
        }
        
    } catch (error) {
        console.error('Error loading car details:', error);
        loading.style.display = 'none';
        contentDiv.innerHTML = `
            <div class="alert alert-danger">
                <p>Failed to load car details. Please try again later.</p>
                <p>Error: ${error.message}</p>
                <a href="/buy.php" class="btn">Back to Car Listings</a>
            </div>
        `;
    }
}

// Function to change main image when clicking on thumbnails
function changeMainImage(src, thumbnail) {
    document.getElementById('main-image').src = src;
    
    // Update active class
    document.querySelectorAll('.car-detail-thumbnail').forEach(thumb => {
        thumb.classList.remove('active');
    });
    
    thumbnail.classList.add('active');
}
</script>

<?php include 'includes/footer.php'; ?>
