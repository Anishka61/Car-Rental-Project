<?php
$brand_slug = 'bentley';
$page_title = ucfirst('bentley') . ' - CaroCrate';
$additional_css = ['/css/car_website.css', '/css/company_logo.css', '/css/custom.css', '/css/brands/bentley.css'];
$additional_js = ['/js/car_website.js', '/js/auth.js', '/js/brands/bentley.js', '/js/filter.js'];
include __DIR__ . '/../includes/header.php';
?>

<!-- Original content from bentley.html -->
    <div class="brand-container">
        
        <!-- Original brand content will go here -->
        <div id="brand-content">
            <!-- Car Brand Name -->
    <div class="brand-name">
    <h1>BENTLEY</h1>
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
                <img src="/images/BentleyContinental.jpg" alt="Model S">
                </a>
                <h3>Bentley Continental</h3>
                <p>The Bentley Continental GT is a luxury grand tourer known for its powerful performance, exquisite craftsmanship, and iconic design.</p>
            </div>

            <!-- Car Model 2 -->
            <div class="car-model" data-type="SUV" data-price="medium">
                <a href="/cars/discoverysport.php">
                <img src="/images/FlyingSpur.jpg" alt="Model 3">
                </a>
                <h3>Bentley Flying Spur</h3>
                <p>The Bentley Flying Spur is a luxurious, high-performance sedan that combines exquisite craftsmanship, cutting-edge technology, and powerful engine options for an unparalleled driving experience.</p>
            </div>

            <!-- Car Model 3 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/discoverysport.php">
                <img src="/images/Bentayga.jpg" alt="Model X">
                </a>
                <h3>Bentley Bentayga</h3>
                <p>The Bentley Bentayga is a luxurious, high-performance SUV combining opulent craftsmanship, cutting-edge technology, and powerful engine options.</p>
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

