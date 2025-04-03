<?php
$car_slug = 'audi';
$page_title = 'Audi' . ' - unknown - CaroCrate';
$additional_css = ['/css/car_website.css', '/css/company_logo.css', '/css/custom.css', '/css/car_details.css', '/css/brands/unknown.css'];
$additional_js = ['/js/car_website.js', '/js/auth.js', '/js/brands/unknown.js'];
include __DIR__ . '/../includes/header.php';
?>
<!-- Original content from audi.html -->
<div id="brand-content">

    

    <!-- Car Brand Name -->
    <div class="brand-name">
    <h1>AUDI</h1>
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
                <a href="urus.html">
                <img src="/images/4.jpg" alt="Model S">
                </a>
                <h3>Audi A4</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 2 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="AudiQ3.html">
                <img src="/images/3.jpg" alt="Model S">
                </a>
                <h3>Audi Q3</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 3 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="urus.html">
                <img src="/images/7.jpg" alt="Model S">
                </a>
                <h3>Audi Q7</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 4 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="urus.html">
                <img src="/images/8.jpg" alt="Model S">
                </a>
                <h3>Audi Q8</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 5 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="urus.html">
                <img src="/images/6.jpg" alt="Model S">
                </a>
                <h3>Audi A6</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 6 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="urus.html">
                <img src="/images/5.jpg" alt="Model S">
                </a>
                <h3>Audi Q5</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model  -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="urus.html">
                <img src="/images/T.jpg" alt="Model S">
                </a>
                <h3>Audi RS e-tron GT</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 8 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="urus.html">
                <img src="/images/T.jpg" alt="Model S">
                </a>
                <h3>Audi e-tron GT</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 9 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="urus.html">
                <img src="/images/k.jpg" alt="Model S">
                </a>
                <h3>Audi Q3 Sportback</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 10 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="urus.html">
                <img src="/images/n.jpg" alt="Model S">
                </a>
                <h3>Audi Q8 e-tron</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 11 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="urus.html">
                <img src="/images/n.jpg" alt="Model S">
                </a>
                <h3>Audi Q8 Sportback e-tron</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 12 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="urus.html">
                <img src="/images/8.jpg" alt="Model S">
                </a>
                <h3>Audi RS Q8</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>

            <!-- Car Model 13 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="urus.html">
                <img src="/images/k.jpg" alt="Model S">
                </a>
                <h3>Audi S5 Sportback</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    

    <script src="lamborghini.js"></script>


</div>
<!-- Footer will be loaded here -->
<?php include(__DIR__ . '/../includes/footer.php'); ?>