<footer>
    <div class="footer-content">
        <div class="footer-section">
            <h3>CaroCrate</h3>
            <p>Your trusted platform for buying and selling quality used cars.</p>
            <div class="social">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
        <div class="footer-section">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="/">Home</a></li>
                <li><a href="/buy.php">Buy Cars</a></li>
                <li><a href="/sell.php">Sell Your Car</a></li>
                <li><a href="/about.php">About Us</a></li>
                <li><a href="/contact.php">Contact</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h3>Car Brands</h3>
            <ul>
                <li><a href="/brands/maruti-suzuki.php">Maruti Suzuki</a></li>
                <li><a href="/brands/hyundai.php">Hyundai</a></li>
                <li><a href="/brands/tata.php">Tata</a></li>
                <li><a href="/brands/toyota.php">Toyota</a></li>
                <li><a href="/brands/honda.php">Honda</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h3>Contact Us</h3>
            <p><i class="fas fa-map-marker-alt"></i> 123 Car Street, Mumbai, India</p>
            <p><i class="fas fa-phone"></i> +91 1234567890</p>
            <p><i class="fas fa-envelope"></i> info@carocrate.com</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> CaroCrate. All rights reserved.</p>
    </div>
</footer>

<?php if(isset($additional_js)): foreach($additional_js as $js): ?>
<script src="<?php echo $js; ?>"></script>
<?php endforeach; endif; ?>
<script src="/assets/js/car_website.js"></script>
</body>
</html>
