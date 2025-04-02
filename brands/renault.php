<?php
$brand_slug = 'renault';
$page_title = ucfirst('renault') . ' - CaroCrate';
$additional_css = ['/css/car_website.css', '/css/company_logo.css', '/css/custom.css', '/css/brands/renault.css'];
$additional_js = ['/js/car_website.js', '/js/auth.js', '/js/brands/renault.js', '/js/filter.js'];
include __DIR__ . '/../includes/header.php';
?>

<!-- Original content from renault.html -->
    <div class="brand-container">
        
        <!-- Original brand content will go here -->
        <div id="brand-content">
            <!-- Header -->
    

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
                <a href="/cars/kwid.php">
                <img src="/images/kwid.jpg" alt="Model S">
                </a>
                <h3>KWID</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 2 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/kiger.php">
                <img src="/images/kiger.jpg" alt="Model S">
                </a>
                <h3>KIGER</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>

            <!-- Car Model 3 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/triber.php">
                <img src="/images/triber.jpg" alt="Model S">
                </a>
                <h3>TRIBERN</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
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

