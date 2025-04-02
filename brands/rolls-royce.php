<?php
$brand_slug = 'rolls-royce';
$page_title = ucfirst('rolls-royce') . ' - CaroCrate';
$additional_css = ['/css/car_website.css', '/css/company_logo.css', '/css/custom.css', '/css/brands/rolls-royce.css'];
$additional_js = ['/js/car_website.js', '/js/auth.js', '/js/brands/rolls-royce.js', '/js/filter.js'];
include __DIR__ . '/../includes/header.php';
?>
<!-- Original content from rolls-royce.html -->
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
                <img src="/images/Phantom.jpg" alt="Model S">
                </a>
                <h3>Rolls-Royce Phantom</h3>
                <p>The Rolls-Royce Phantom is the epitome of luxury, offering unparalleled craftsmanship, a whisper-quiet ride, and timeless elegance.</p>
            </div>

            <!-- Car Model 2 -->
            <div class="car-model" data-type="SUV" data-price="medium">
                <a href="/cars/discoverysport.php">
                <img src="/images/cullinan.jpg" alt="Model 3">
                </a>
                <h3>Rolls-Royce Cullinan</h3>
                <p>The Rolls-Royce Cullinan is a luxury SUV that combines opulent comfort, advanced technology, and powerful performance, epitomizing Rolls-Royce's signature elegance and refinement.</p>
            </div>

            <!-- Car Model 3 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/discoverysport.php">
                <img src="/images/Spectre.jpg" alt="Model X">
                </a>
                <h3>Rolls-Royce Spectre</h3>
                <p>The Rolls-Royce Spectre is a luxurious, all-electric ultra-luxury coupe, blending cutting-edge electric performance with the brand's signature opulence and craftsmanship.</p>
            </div>

            <!-- Car Model 4 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/discoverysport.php">
                <img src="/images/ghostseries11.jpg" alt="Model X">
                </a>
                <h3>Rolls-Royce Ghost Series II</h3>
                <p>The Rolls-Royce Ghost Series II is a luxurious, refined, and technologically advanced ultra-luxury sedan, offering unparalleled comfort, performance, and craftsmanship.</p>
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

