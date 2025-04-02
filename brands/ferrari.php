<?php
$brand_slug = 'ferrari';
$page_title = ucfirst('ferrari') . ' - CaroCrate';
$additional_css = ['/css/car_website.css', '/css/company_logo.css', '/css/custom.css', '/css/brands/ferrari.css'];
$additional_js = ['/js/car_website.js', '/js/auth.js', '/js/brands/ferrari.js', '/js/filter.js'];
include __DIR__ . '/../includes/header.php';
?>
<!-- Original content from ferrari.html -->
    <div class="brand-container">
        
        <!-- Original brand content will go here -->
        <div id="brand-content">
            <!-- Car Brand Name -->
    <div class="brand-name">
    <h1>LAND ROVER</h1>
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
                <a href="/cars/urus.php">
                <img src="/images/SF90Stradale.jpg" alt="Model S">
                </a>
                <h3>Ferrari SF90 Stradale</h3>
                <p>A high-performance hybrid supercar combining a twin-turbo V8 engine with electric motors for exceptional power and efficiency.</p>
            </div>

            <!-- Car Model 2 -->
            <div class="car-model" data-type="SUV" data-price="medium">
                <a href="/cars/discoverysport.php">
                <img src="/images/F8Tributo.jpg" alt="Model 3">
                </a>
                <h3>Ferrari F8 Tributo</h3>
                <p>A stunning mid-engine V8 supercar that combines blistering performance, cutting-edge technology, and iconic Italian design.</p>
            </div>

            <!-- Car Model 3 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/discoverysport.php">
                <img src="/images/FerrariRoma.jpg" alt="Model X">
                </a>
                <h3>Ferrari Roma</h3>
                <p>The Ferrari Roma is a sleek, front-engine V8 grand tourer blending timeless elegance with cutting-edge performance.</p>
            </div>

            <!-- Car Model 4 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/discoverysport.php">
                <img src="/images/Ferrari296GTB.jpg" alt="Model X">
                </a>
                <h3>Ferrari 296 GTB</h3>
                <p>The Ferrari 296 GTB is a sleek, mid-rear-engined hybrid sports car combining a twin-turbo V6 with electric power for exceptional performance and efficiency.</p>
            </div>

            <!-- Car Model 5 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/Ferrari 812.php">
                <img src="/images/Ferrari812.jpg" alt="Model X">
                </a>
                <h3>Ferrari 812</h3>
                <p>The Ferrari 812 Superfast is a high-performance, front-engine V12 grand tourer known for its exceptional power, speed, and luxurious design.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
        </div>
    </div>

    <!-- Footer will be loaded here -->
<?php include(__DIR__ . '/../includes/footer.php'); ?>
<style>
#filters {
    background: #fff;
    padding: 20px;
    text-align: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

#filters h2 {
    font-size: 24px;
    margin-bottom: 20px;
    color: #333;
}

.filter-options {
    display: flex;
    justify-content: center;
    gap: 20px;
}

.filter-options select {
    padding: 8px;
    font-size: 14px;
    border: 1px solid #ddd;
    border-radius: 5px;
    background: #fff;
    color: #333;
    cursor: pointer;
}

.filter-options select:hover {
    border-color: #fe5b3d;
}
</style>

