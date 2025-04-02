<?php
$page_title = 'CaroCrate - Used Car Marketplace';
$additional_css = ['/css/custom.css', "/css/car_website.css"];
$additional_js = ['/js/auth.js','https://unpkg.com/scrollreveal' , "/js/car_website.js"  ];
include 'includes/header.php';
?>

<section class="home" id="home">
    <div class="text">
        <h1><span>Looking</span> to <br>buy a Used Car</h1>
        <p>BOOK A CAR TODAY!</p>
    </div>
    <div class="form-container">
    </div>
</section>

<section class="about" id="about">
    <div class="heading">
        <span>About Us</span>
        <h1>Best Customer Experience</h1>
    </div>
    <div class="about-container">
        <div class="about-img">
            <img src="/images/about.png" alt="">
        </div>
        <div class="about-text">
            <span> About Us</span>
            <p>Welcome to CaroCrate, your ultimate destination for all things automotive! Whether you're looking to buy, sell,
            or simply learn more about cars, we’re here to make your journey seamless, informative, and enjoyable.<br><br>
            At CaroCrate, we understand that buying or selling a used car can be both exciting and overwhelming. That’s why we’ve
            created a platform that combines comprehensive car information with a user-friendly marketplace. Our goal is to empower you with 
            the knowledge and tools you need to make confident decisions, whether you’re a first-time buyer, a seasoned car enthusiast, or someone
            looking to sell their vehicle.</p>
            <a href="aboutus.html" class="btn">Learn More</a>
        </div>
    </div>
</section>


<!-- Rest of the index page content... -->
<section class="services" id="services">
    <div class="heading">
        <span></span>
        <h1>PREMIUM CAR BRANDS</h1>
    </div>
    <div class="services-container" id="premium-brands">
            <!-- BMW -->
            <div class="box">
                <div class="box-img">
                    <a href="/brands/bmw.php">
                        <img src="/images/bmwlogo.jpg" alt="BMW">
                    </a>
                </div>
            </div>
            <!-- Mercedes -->
            <div class="box">
                <div class="box-img">
                    <a href="/brands/mercedes.php">
                        <img src="/images/mercedes.jpg" alt="Mercedes">
                    </a>
                </div>
            </div>
            <!-- Audi -->
            <div class="box">
                <div class="box-img">
                    <a href="/brands/audi.php">
                        <img src="/images/audi.jpg" alt="Audi">
                    </a>
                </div>
            </div>
            <!-- Land Rover -->
            <div class="box">
                <div class="box-img">
                    <a href="/brands/landrover.php">
                        <img src="/images/landrover.jpg" alt="Land Rover">
                    </a>
                </div>
            </div>
            <!-- Jaguar -->
            <div class="box">
                <div class="box-img">
                    <a href="/brands/jaguar.php">
                        <img src="/images/jaguar.jpg" alt="Jaguar">
                    </a>
                </div>
            </div>
            <!-- Bentley -->
            <div class="box">
                <div class="box-img">
                    <a href="/brands/bentley.php">
                        <img src="/images/bentlylogo.jpg" alt="Bentley">
                    </a>
                </div>
            </div>
            <!-- Lexus -->
            <div class="box">
                <div class="box-img">
                    <a href="/brands/lexus.php">
                        <img src="/images/lexus.jpg" alt="Lexus">
                    </a>
                </div>
            </div>
            <!-- Rolls Royce -->
            <div class="box">
                <div class="box-img">
                    <a href="/brands/rolls-royce.php">
                        <img src="/images/rollsroyce.jpg" alt="Rolls Royce">
                    </a>
                </div>
            </div>
            <!-- Lamborghini -->
            <div class="box">
                <div class="box-img">
                    <a href="/brands/lamborghini.php">
                        <img src="/images/lamborghini.jpg" alt="Lamborghini">
                    </a>
                </div>
            </div>
            <!-- Ferrari -->
            <div class="box">
                <div class="box-img">
                    <a href="/brands/ferrari.php">
                        <img src="/images/ferrari.jpg" alt="Ferrari">
                    </a>
                </div>
            </div>
        </div>
    </div>

    <section class="reviews" id="reviews">
        <div class="heading">
            <h1>Meet Our Team</h1>
        </div>
        <div class="reviews-container">
            <div class="box">
                <div class="rev-img">
                    <img src="/images/anuragphoto.jpg" alt="Team Member">
                </div>
                <h2>Anurag Khadatkar</h2>
                <p>Our chief engineer and car expert with over 10 years of experience in the automobile industry. Passionate about connecting people with their dream cars.</p>
            </div>

            <div class="box">
                <div class="rev-img">
                    <img src="/images/shreyashbhorkar.jpg" alt="Team Member">
                </div>
                <h2>Shreyash Babasaheb Ambedkar</h2>
                <p>Head of marketing and customer relations, dedicated to ensuring every customer has a seamless experience buying or selling their vehicle.</p>
            </div>
        </div>
    </section>
            
</section>

<?php include 'includes/footer.php'; ?>
