<?php

$page_title = 'Buy Used Cars - CaroCrate';
$additional_css = ['/css/buying.css', '/css/custom.css'];
$additional_js = ["/assets/js/auth.js", '/assets/js/buy.js' ];

include 'includes/header.php';
?>

<section id="home" class="hero">
    <div class="container">
        <h2>Find Your Dream Car</h2>
        <p>Explore our wide range of cars and find the perfect one for you.</p>
        <a href="#cars" class="cta-button">Browse Cars</a>
    </div>
</section>

<section id="cars" class="car-section">
    <div class="container">
        <h2>Available Cars</h2>
            <!-- Search and Filter Section -->
            <div class="filters">
                <div class="search-box">
                    <input type="text" id="search-input" placeholder="Search by brand or model...">
                    <button id="search-btn"><i class="fas fa-search"></i></button>
                </div>
                
                <div class="filter-options">
                    <select id="brand-filter">
                        <option value="">All Brands</option>
                        <!-- Brands will be loaded dynamically -->
                    </select>
                    
                    <select id="fuel-filter">
                        <option value="">All Fuel Types</option>
                        <option value="Petrol">Petrol</option>
                        <option value="Diesel">Diesel</option>
                        <option value="CNG">CNG</option>
                        <option value="Electric">Electric</option>
                        <option value="Hybrid">Hybrid</option>
                    </select>
                    
                    <select id="price-filter">
                        <option value="">All Prices</option>
                        <option value="0-500000">Under ₹5 Lakh</option>
                        <option value="500000-1000000">₹5 Lakh - ₹10 Lakh</option>
                        <option value="1000000-2000000">₹10 Lakh - ₹20 Lakh</option>
                        <option value="2000000-5000000">₹20 Lakh - ₹50 Lakh</option>
                        <option value="5000000-99999999">Above ₹50 Lakh</option>
                    </select>
                </div>
            </div>
            


        
        <!-- Car Listings UI -->
        <!-- Will be populated by JavaScript -->
        <div id="car-list" class="car-list"></div>
        
        <div id="loading" class="loading">
            <div class="spinner"></div>
            <p>Loading cars...</p>
        </div>

            <div id="pagination" class="pagination">
                <!-- Pagination buttons will be added here -->
            </div>

    </div>

</section>


    <section id="testimonials" class="testimonials-section">
        <div class="container">
            <h2>What Our Customers Say</h2>
            <div class="testimonials">
                <div class="testimonial">
                    <p>"CaroCrate helped me find the perfect car at an amazing price. Highly recommended!"</p>
                    <p class="author">- John Doe</p>
                </div>
                <div class="testimonial">
                    <p>"The team at CaroCrate is professional and friendly. I had a great experience!"</p>
                    <p class="author">- Jane Smith</p>
                </div>
                <div class="testimonial">
                    <p>"I love my new car! Thanks, CaroCrate, for making the process so easy."</p>
                    <p class="author">- Mike Johnson</p>
                </div>
            </div>
        </div>
    </section>

 <div id="car-modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modal-title"></h2>
            <img id="modal-image" src="" alt="">
            <p id="modal-price"></p>
            <div id="modal-specifications"></div>
            <div id="modal-actions" class="modal-actions">
                <a href="#" id="view-details-btn" class="btn primary-btn">View Full Details</a>
                <a href="#" id="contact-seller-btn" disabled class="btn secondary-btn">Contact Seller</a>
            </div>
        </div>
    </div>


<?php include 'includes/footer.php'; ?>
