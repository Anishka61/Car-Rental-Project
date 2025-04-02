<?php
$brand_slug = 'mercedes';
$page_title = ucfirst('mercedes') . ' - CaroCrate';
$additional_css = ['/css/car_website.css', '/css/company_logo.css', '/css/custom.css', '/css/brands/mercedes.css'];
$additional_js = ['/js/car_website.js', '/js/auth.js', '/js/brands/mercedes.js', '/js/filter.js'];
include __DIR__ . '/../includes/header.php';
?>

<!-- Original content from mercedes.html -->
    <div class="brand-container">
        
        <!-- Original brand content will go here -->
        <div id="brand-content">
            <!-- Car Brand Name -->
    <div class="brand-name">
    <h1>MERCEDES-BENZ</h1>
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
                <img src="/images/Mercedes-BenzGLA.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz GLA</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 2 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/AudiQ3.php">
                <img src="/images/Mercedes-BenzGLS.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz GLS</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 3 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzS-Class.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz S-Class</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 4 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzC-Class.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz C-Class</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 5 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzMaybachGLS.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz Maybach GLS</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 6 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzE-Class.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz E-Class</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model  -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzG-Class.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz G-Class</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 8 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzEQSSUV.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz EQS SUV</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 9 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzGLC.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz GLC</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 10 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzEQB.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz EQB</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 11 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzAMGSL.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz AMG SL</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 12 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzG-ClassElectric.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz G-Class Electric</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>

            <!-- Car Model 13 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzEQESUV.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz EQE SUV</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 1 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzAMGC43.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz AMG C43</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 2 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/Mercedes-Benz AMG GLC 43.php">
                <img src="/images/Mercedes-BenzAMGGLC43.jpg" alt="Model S">
                </a>
                <h3>AMercedes-Benz AMG GLC 43</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 3 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzMaybachEQSSUV.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz Maybach EQS SUV</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 4 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzEQS.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz EQS</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 5 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzAMGA45S.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz AMG A 45 S</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 6 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzGLE.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz GLE</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model  -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzMaybachS-Class.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz Maybach S-Class</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 8 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzAMGC63.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz AMG C 63</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>

            <!-- Car Model 9 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzEQA.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz EQA</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 10 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzGLB.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz GLB</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 11 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/AudiQ8Sportbacke-tron.jpg" alt="Model S">
                </a>
                <h3>Audi Q8 Sportback e-tron</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 12 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzCLECabriolet.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz CLE Cabriolet</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>

            <!-- Car Model 13 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzA-ClassLimousine.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz A-Class Limousine</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 9 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzAMGGLE53.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz AMG GLE 53</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 10 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzAMGE53Cabriolet.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz AMG E 53 Cabriolet</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>
            <!-- Car Model 11 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzAMGEQS.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz AMG EQS</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 12 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzAMGGLA35.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz AMG GLA 35</h3>
                <p>The Jaguar E-Pace is a compact luxury SUV combining sporty performance, elegant design, and advanced technology.</p>
            </div>

            <!-- Car Model 13 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzAMGGT4DoorCoupe.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz AMG GT 4 Door Coupe</h3>
                <p>The Jaguar F-PACE is a luxury performance SUV combining sleek design, advanced technology, and dynamic driving capabilities.</p>
            </div>

            <!-- Car Model 13 -->
            <div class="car-model" data-type="SUV" data-price="high">
                <a href="/cars/urus.php">
                <img src="/images/Mercedes-BenzAMGS63.jpg" alt="Model S">
                </a>
                <h3>Mercedes-Benz AMG S 63</h3>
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

