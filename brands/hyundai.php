<?php
$brand_slug = 'hyundai';
$page_title = ucfirst('hyundai') . ' - CaroCrate';
$additional_css = ['/css/car_website.css', '/css/company_logo.css', '/css/custom.css', '/css/brands/hyundai.css'];
$additional_js = ['/js/car_website.js', '/js/auth.js', '/js/brands/hyundai.js', '/js/filter.js'];
include __DIR__ . '/../includes/header.php';
?>

<!-- Original content from hyundai.html -->
    <div class="brand-container">
        
        <!-- Original brand content will go here -->
        <div id="brand-content">
            <!-- Car Brand Name -->
    <div class="brand-name">
    <h1>HYUNDAI</h1>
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
                <a href="/cars/i10nios.php">
                <img src="/images/i10.jpg" alt="Model S">
                </a>
                <h3>GRAND i10 NIOS</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 2 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/aura.php">
                <img src="/images/aura.jpg" alt="Model S">
                </a>
                <h3>AURA</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 3 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/exter.php">
                <img src="/images/exter.jpg" alt="Model S">
                </a>
                <h3>EXTER</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 4 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/i20.php">
                <img src="/images/i20.jpg" alt="Model S">
                </a>
                <h3>i20</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 5 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/venue.php">
                <img src="/images/venue.jpg" alt="Model S">
                </a>
                <h3>VENUE</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 6 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/verna.php">
                <img src="/images/verna.jpg" alt="Model S">
                </a>
                <h3>VERNA</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>

            <!-- Car Model  -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/creta.php">
                <img src="/images/creta.jpg" alt="Model S">
                </a>
                <h3>CRETA</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 8 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/cretaEV.php">
                <img src="/images/cretaEV.jpg" alt="Model S">
                </a>
                <h3>CRETA EV</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 9 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/alcazar.php">
                <img src="/images/alcazar.jpg" alt="Model S">
                </a>
                <h3>ALCAZAR</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 10 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/tucson.php">
                <img src="/images/tucson.jpg" alt="Model S">
                </a>
                <h3>VELLFIRE</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 11 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/ioniq5.php">
                <img src="/images/ioniq5.JPG" alt="Model S">
                </a>
                <h3>LAND CRUISER</h3>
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

