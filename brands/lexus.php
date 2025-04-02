<?php
$brand_slug = 'lexus';
$page_title = ucfirst('lexus') . ' - CaroCrate';
$additional_css = ['/css/car_website.css', '/css/company_logo.css', '/css/custom.css', '/css/brands/lexus.css'];
$additional_js = ['/js/car_website.js', '/js/auth.js', '/js/brands/lexus.js', '/js/filter.js'];
include __DIR__ . '/../includes/header.php';
?>
<!-- Original content from lexus.html -->
    <div class="brand-container">
        
        <!-- Original brand content will go here -->
        <div id="brand-content">
            <!-- Car Brand Name -->
    <div class="brand-name">
    <h1>LEXUS</h1>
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
                <img src="/images/lexuses.jpg" alt="Model S">
                </a>
                <h3>Lexus ES</h3>
                <p>The Lexus ES is a luxury midsize sedan known for its refined comfort, smooth ride, and upscale features, blending elegance with reliability.</p>
            </div>

            <!-- Car Model 2 -->
            <div class="car-model" data-type="SUV" data-price="medium">
                <a href="/cars/discoverysport.php">
                <img src="/images/LexusLM.jpg" alt="Model 3">
                </a>
                <h3>Lexus LM</h3>
                <p>The Lexus LM is a luxury multi-purpose vehicle (MPV) that combines premium comfort, advanced technology, and refined design, offering a spacious and opulent experience for both drivers and passengers.</p>
            </div>

            <!-- Car Model 3 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/discoverysport.php">
                <img src="/images/LexusNX.jpg" alt="Model X">
                </a>
                <h3>Lexus NX</h3>
                <p>The Lexus NX is a luxury compact SUV known for its stylish design, advanced technology, and a choice of efficient gasoline or hybrid powertrains.</p>
            </div>

            <!-- Car Model 4 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/discoverysport.php">
                <img src="/images/LexusRX.jpg" alt="Model X">
                </a>
                <h3>Lexus RX</h3>
                <p>The Lexus RX is a luxury midsize SUV known for its refined comfort, advanced technology, and reliable performance.</p>
            </div>

            <!-- Car Model 5 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/Ferrari 812.php">
                <img src="/images/LexusLX.jpg" alt="Model X">
                </a>
                <h3>Lexus LX</h3>
                <p>The Lexus LX is a full-size luxury SUV known for its premium features, robust off-road capabilities, and powerful V8 engine, offering a blend of opulence and performance.</p>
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

