<?php
$brand_slug = 'mg';
$page_title = ucfirst('mg') . ' - CaroCrate';
$additional_css = ['/css/car_website.css', '/css/company_logo.css', '/css/custom.css', '/css/brands/mg.css'];
$additional_js = ['/js/car_website.js', '/js/auth.js', '/js/brands/mg.js', '/js/filter.js'];
include '/home/baby/workflow/projects/car_node/php_project/includes/header.php';
?>
// Don't display the main title in header.php for brand pages
$hide_main_title = true;

<!-- Original content from mg.html -->
    <div class="brand-container">
        <div class="brand-header">
            <h1>MG</h1>
        </div>
        
        <!-- Original brand content will go here -->
        <div id="brand-content">
            <!-- Car Brand Name -->
    <div class="brand-name">
    <h1>MORRIS GARAGES</h1>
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
                <a href="/cars/astor.php">
                <img src="/images/astor.jpg" alt="Model S">
                </a>
                <h3>ASTOR</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 2 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/hector.php">
                <img src="/images/hector.jpg" alt="Model S">
                </a>
                <h3>HECTOR</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 3 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/gloster.php">
                <img src="/images/gloster.jpg" alt="Model S">
                </a>
                <h3>GLOSTER</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 4 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/comet.php">
                <img src="/images/comet.jpg" alt="Model S">
                </a>
                <h3>COMET EV</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 5 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/zs.php">
                <img src="/images/zs.jpg" alt="Model S">
                </a>
                <h3>ZS EV</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 6 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/windsor.php">
                <img src="/images/windsor.jpg" alt="Model S">
                </a>
                <h3>WINDSOR EV</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>

            

        </div>
    </section>

    <!-- Footer -->
        </div>
    </div>

    <!-- Footer will be loaded here -->
<?php include('/home/baby/workflow/projects/car_node/php_project/includes/footer.php'); ?>
