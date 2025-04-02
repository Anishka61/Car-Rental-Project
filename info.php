<?php
$page_title = 'Car Brands - CaroCrate';
$additional_css = ['/assets/css/company_logo.css', '/assets/css/custom.css'];
$additional_js = ['/assets/js/auth.js'];
include 'includes/header.php';
?>


    <!-- Header will be loaded here -->
    <!-- Car Models Section -->
    <section id="car-models" class="car-models" style="margin-top: 100px;">
        <h1>TOP CAR BRANDS</h1>
        <p>Explore our collection and find the best deals on cars from top brands.</p>
        <div class="car-grid" id="car-grid">
            <!-- Car Model - MAHINDRA -->
            <div class="car-model">
                <a href="/brands/mahindra.php">
                <img src="/images/mahindralogo.jpg" alt="Mahindra">
                </a>
                <h3>MAHINDRA</h3>
            </div>
            
            <!-- Car Model - MARUTI SUZUKI -->
            <div class="car-model">
                <a href="/brands/maruti-suzuki.php">
                <img src="/images/suzukilogo.jpg" alt="Maruti Suzuki">
                </a>
                <h3>MARUTI SUZUKI</h3>
            </div>

            <!-- Car Model - TOYOTA -->
            <div class="car-model">
                <a href="/brands/toyota.php">
                <img src="/images/toyatalogo.jpg" alt="Toyota">
                </a>
                <h3>TOYOTA</h3>   
            </div>

            <!-- Car Model - HONDA -->
            <div class="car-model">
                <a href="/brands/honda.php">
                <img src="/images/hondalogo.jpg" alt="Honda">
                </a>
                <h3>HONDA</h3>
            </div>

            <!-- Car Model - HYUNDAI -->
            <div class="car-model">
                <a href="/brands/hyundai.php">
                <img src="/images/hyundailogo.jpg" alt="Hyundai">
                </a>
                <h3>HYUNDAI</h3>
            </div>

            <!-- Car Model - KIA -->
            <div class="car-model">
                <a href="/brands/kia.php">
                <img src="/images/kia.jpg" alt="Kia">
                </a>
                <h3>KIA</h3>                
            </div>

            <!-- Car Model - MG -->
            <div class="car-model">
                <a href="/brands/mg.php">
                <img src="/images/mglogo.jpg" alt="MG">
                </a>
                <h3>MG</h3>    
            </div>

            <!-- Car Model - TATA -->
            <div class="car-model">
                <a href="/brands/tata.php">
                <img src="/images/tatalogo.jpg" alt="Tata">
                </a>
                <h3>TATA</h3>
            </div>

            <!-- Car Model - NISSAN -->
            <div class="car-model">
                <a href="/brands/nissan.php">
                <img src="/images/nissan.jpg" alt="Nissan">
                </a>
                <h3>NISSAN</h3>       
            </div>

            <!-- Car Model - CITROEN -->
            <div class="car-model">
                <a href="/brands/citroen.php">
                <img src="/images/citroen.jpg" alt="Citroen">
                </a>
                <h3>CITROEN</h3>      
            </div>
            
            <!-- Car Model - SKODA -->
            <div class="car-model">
                <a href="/brands/skoda.php">
                <img src="/images/skoda.jpg" alt="Skoda">
                </a>
                <h3>SKODA</h3>               
            </div>

            <!-- Car Model - VOLKSWAGEN -->
            <div class="car-model">
                <a href="/brands/volkswagen.php">
                <img src="/images/volkswagan.jpg" alt="Volkswagen">
                </a>
                <h3>VOLKSWAGEN</h3>
            </div>

            <!-- Car Model - JEEP -->
            <div class="car-model">
                <a href="/brands/jeep.php">
                <img src="/images/jeeplogo.jpg" alt="Jeep">
                </a>
                <h3>JEEP</h3>
            </div>

            <!-- Car Model - RENAULT -->
            <div class="car-model">
                <a href="/brands/renault.php">
                <img src="/images/renault.jpg" alt="Renault">
                </a>
                <h3>RENAULT</h3>
            </div>
        </div>
    </section>

    <!-- Footer will be loaded here -->

    <script src="/js/auth.js"></script>
    <script>
        // Load header and footer
        document.addEventListener('DOMContentLoaded', function() {
            // Load header
            fetch('/partials/header.html')
                .then(response => response.text())
                .then(data => {
                    document.getElementById('header-container').innerHTML = data;
                });
                
            // Load footer
            fetch('/partials/footer.html')
                .then(response => response.text())
                .then(data => {
                    document.getElementById('footer-container').innerHTML = data;
                });
        });
    </script>

<?php include 'includes/footer.php'; ?>
