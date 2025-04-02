<?php
$brand_slug = 'landrover';
$page_title = ucfirst('landrover') . ' - CaroCrate';
$additional_css = ['/css/car_website.css', '/css/company_logo.css', '/css/custom.css', '/css/brands/landrover.css'];
$additional_js = ['/js/car_website.js', '/js/auth.js', '/js/brands/landrover.js', '/js/filter.js'];
include __DIR__ . '/../includes/header.php';
?>

<!-- Original content from landrover.html -->
    <div class="brand-container">
        
        <!-- Original brand content will go here -->
        <div id="brand-content">
            <!-- Header -->
    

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
                <a href="/cars/anutata.php">
                <img src="/images/discoverysport.jpg" alt="Model S">
            </a>
                <h3>Discovery Sport</h3>
                <p>Compact luxury SUV that combines rugged off-road capability with stylish design and advanced technology.</p>
            </div>

            

            <!-- Car Model 2 -->
            <div class="car-model" data-type="SUV" data-price="medium">
                <img src="/images/evoque.jpg" alt="Model 3">
                <h3>Range Rover Evoque</h3>
                <p>Compact luxury SUV known for its stylish design, premium interior, and capable off-road performance</p>
            </div>

            <!-- Car Model 3 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <img src="/images/velar.jpg" alt="Model X">
                <h3>Range Rover Velar</h3>
                <p>A mid-size luxury SUV known for its sophisticated design, advanced technology, and exceptional off-road capabilities.</p>
            </div>

            <!-- Car Model 4 -->
            <div class="car-model" data-type="SUV" data-price="medium">
                <img src="/images/discovery.jpg" alt="Model Y">
                <h3>Discovery</h3>
                <p>Versatile and rugged luxury SUV known for its off-road capability, spacious interior, and premium design.</p>
            </div>

            <div class="car-model" data-type="SUV" data-price="medium">
                <img src="/images/RangeRoverSport.jpg" alt="Model Y">
                <h3>Range Rover Sport</h3>
                <p>Luxury SUV combining off-road capability with high-performance dynamics and premium design.</p>
            </div>

            <div class="car-model" data-type="SUV" data-price="medium">
                <img src="/images/defender.jpg" alt="Model Y">
                <h3>Defender</h3>
                <p>Defender is a rugged, iconic off-road vehicle known for its durability, versatility, and timeless design.</p>
            </div>

            <div class="car-model" data-type="SUV" data-price="medium">
                <img src="/images/RangeRover.jpg" alt="Model Y">
                <h3>Range Rover</h3>
                <p>Range Rover is a luxury full-size SUV known for its premium design, advanced off-road capabilities, and sophisticated technology.</p>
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

