<?php
$brand_slug = 'volkswagen';
$page_title = ucfirst('volkswagen') . ' - CaroCrate';
$additional_css = ['/css/car_website.css', '/css/company_logo.css', '/css/custom.css', '/css/brands/volkswagen.css'];
$additional_js = ['/js/car_website.js', '/js/auth.js', '/js/brands/volkswagen.js', '/js/filter.js'];
include '/home/baby/workflow/projects/car_node/php_project/includes/header.php';
?>
// Don't display the main title in header.php for brand pages
$hide_main_title = true;

<!-- Original content from volkswagen.html -->
    <div class="brand-container">
        <div class="brand-header">
            <h1>Volkswagen</h1>
        </div>
        
        <!-- Original brand content will go here -->
        <div id="brand-content">
            <!-- Car Brand Name -->
    <div class="brand-name">
    <h1>VOLKSWAGAN</h1>
    </div>

    <!-- Filter Section -->
    <section id="filters">
        <h2>Filter by:</h2>
        <div class="filter-options">
            <select id="type-filter">
                <option value="all">All Types</option>
                <option value="Sedan">Sedan</option>
                <option value="SUV">SUV</option>
                <option value="Coupe">Coupe</option>
                <option value="Hatchback">Hatchback</option>
            </select>
            <select id="price-filter">
                <option value="all">All Prices</option>
                <option value="low">Under $30,000</option>
                <option value="medium">$30,000 - $60,000</option>
                <option value="high">Over $60,000</option>
            </select>
        </div>
    </section>

    <!-- Car Models Section -->
    <section id="car-models">
        <h2>Our Car Models</h2>
        <div class="car-grid" id="car-grid">
            
            <!-- Car Model 1 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/virtus.php">
                <img src="/images/virtus.jpg" alt="Model S">
                </a>
                <h3>VIRTUS</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 2 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/taigun.php">
                <img src="/images/taigun.jpg" alt="Model S">
                </a>
                <h3>TAIGUN</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>

            <!-- Car Model 3 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/tiguan.php">
                <img src="/images/tiguan.jpg" alt="Model S">
                </a>
                <h3>TIGUAN</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>        
            
        </div>
    </section>

    <!-- Footer -->
        </div>
    </div>

    <!-- Footer will be loaded here -->
<?php include('/home/baby/workflow/projects/car_node/php_project/includes/footer.php'); ?>
