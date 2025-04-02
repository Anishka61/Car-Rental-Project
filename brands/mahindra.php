<?php
$brand_slug = 'mahindra';
$page_title = ucfirst('mahindra') . ' - CaroCrate';
$additional_css = [ '/css/company_logo.css', '/css/custom.css'];
$additional_js = ['/js/car_website.js', '/js/auth.js', '/js/brands/mahindra.js', '/js/filter.js'];
include __DIR__ . '/../includes/header.php';
?>

<!-- Original content from mahindra.html -->
    <div class="brand-container">
        
        <!-- Original brand content will go here -->
        <div id="brand-content">
            <!-- Car Brand Name -->
    <div class="brand-name">
    <h1>MAHINDRA</h1>
    </div>

    <!-- Filter Section -->
    <section id="filters" style="">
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
                <a href="/cars/xuv3oo.php">
                <img src="/images/xuv300.jpg" alt="Model S">
                </a>
                <h3>XUV 3OO</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 2 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/bolero.php">
                <img src="/images/bolero.jpg" alt="Model S">
                </a>
                <h3>BOLERO</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>

            <!-- Car Model 3 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/boleroneo.php">
                <img src="/images/boleroneo.jpg" alt="Model S">
                </a>
                <h3>BOLERO NEO</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 4 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/thar3.php">
                <img src="/images/thar3.jpg" alt="Model S">
                </a>
                <h3>THAR</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 5 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/tharroxx.php">
                <img src="/images/tharroxx.jpg" alt="Model S">
                </a>
                <h3>THAR ROXX</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 6 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/scorpioclassic.php">
                <img src="/images/scorpioclassic.jpg" alt="Model S">
                </a>
                <h3>SCORPIO CLASSIC</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>

             <!-- Car Model 11 -->
             <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/scorpion.php">
                <img src="/images/scorpion.jpg" alt="Model S">
                </a>
                <h3>SCORPIO N</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model  -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/xuv700.php">
                <img src="/images/xuv700.jpg" alt="Model S">
                </a>
                <h3>XUV 700</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>            

            <!-- Car Model 8 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/xuv400.jpg">
                <img src="/images/xuv400.jpg" alt="Model S">
                </a>
                <h3>XUV 400</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 9 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/be6e.php">
                <img src="/images/be6e.jpg" alt="Model S">
                </a>
                <h3>BE 6</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 10 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/xuv.e9.jpg">
                <img src="/images/xuv.e9.jpg" alt="Model S">
                </a>
                <h3>XEV 9e</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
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

