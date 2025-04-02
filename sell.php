<?php

$page_title = 'Sell Your Car - CaroCrate';
$additional_css = [
    '/css/car_website.css',
    '/css/selling.css', 
    '/css/custom.css',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css'
];
$additional_js = [
    '/js/auth.js',
    '/js/sell.js'
];

$show_success = isset($_GET['success']) && $_GET['success'] == '1';

include 'includes/header.php';
?>

<div class="progress-bar">
    <div class="progress" id="progress"></div>
</div>

<div class="illustration-section">
    <p>We make selling your car easy and hassle-free!</p>
</div>

<div class="container">
    <?php if($show_success): ?>
    <div id="confirmation">
        <h2>Thank you for submitting your car listing!</h2>
        <p>Your car has been successfully listed on our marketplace.</p>
        <p>Potential buyers will be able to view your listing and contact you using the information you provided.</p>
        <div class="confirmation-actions">
            <a href="/buy.php" class="btn">Browse Cars</a>
        </div>
    </div>
    <?php else: ?>
    
    <form id="carForm" method="post" action="/controllers/car_listing_controller.php" enctype="multipart/form-data">
        <input type="hidden" name="action" value="create">
        
        <div class="form-group">
            <label for="make"><i class="fas fa-car-side"></i> Car Maker:</label>
            <input type="text" id="make" name="make" required>
        </div>

        <div class="form-group">
            <label for="model"><i class="fas fa-car"></i> Model:</label>
            <input type="text" id="model" name="model" required>
        </div>

        <div class="form-group">
            <label for="year"><i class="fas fa-calendar-alt"></i> Year:</label>
            <input type="number" id="year" name="year" required>
        </div>

        <div class="form-group">
            <label for="mileage"><i class="fas fa-tachometer-alt"></i> Mileage (km):</label>
            <input type="number" id="mileage" name="mileage" required>
        </div>

        <div class="form-group">
            <label for="price"><i class="fas fa-rupee-sign"></i> Price (₹):</label>
            <input type="number" id="price" name="price" required>
        </div>

        <div class="form-group">
            <label for="contact"><i class="fas fa-phone"></i> Contact Info:</label>
            <input type="text" id="contact" name="contact" required>
        </div>

        <div class="form-group">
            <label for="description"><i class="fas fa-file-alt"></i> Description:</label>
            <textarea id="description" name="description" rows="4" required></textarea>
        </div>

        <div class="form-group">
            <label for="engine"><i class="fas fa-cogs"></i> Engine:</label>
            <input type="text" id="engine" name="engine" required>
        </div>

        <div class="form-group">
            <label for="transmission"><i class="fa-solid fa-car-side"></i> Transmission:</label>
            <input type="text" id="transmission" name="transmission" required>
        </div>

        <div class="form-group">
            <label for="fuel_type"><i class="fa-solid fa-droplet"></i> Fuel Type:</label>
            <input type="text" id="fuel_type" name="fuel_type" required>
        </div>

        <div class="form-group">
            <label for="color"><i class="fa-solid fa-pallet"></i> Color:</label>
            <input type="text" id="color" name="color" required>
        </div>

        <div class="form-group">
            <label for="seats"><i class="fa-solid fa-chair"></i> Seats:</label>
            <input type="number" id="seats" name="seats" required>
        </div>

        <div class="form-group">
            <label><i class="fas fa-cogs"></i> Car Features:</label>
            <div class="features-grid">
                <label><input type="checkbox" name="features[]" value="Air Conditioning"> Air Conditioning</label>
                <label><input type="checkbox" name="features[]" value="Bluetooth"> Bluetooth</label>
                <label><input type="checkbox" name="features[]" value="GPS Navigation"> GPS Navigation</label>
                <label><input type="checkbox" name="features[]" value="Sunroof"> Sunroof</label>
                <label><input type="checkbox" name="features[]" value="Leather Seats"> Leather Seats</label>
                <label><input type="checkbox" name="features[]" value="Backup Camera"> Backup Camera</label>
                <label><input type="checkbox" name="features[]" value="Keyless Entry"> Keyless Entry</label>
                <label><input type="checkbox" name="features[]" value="Parking Sensors"> Parking Sensors</label>
                <label><input type="checkbox" name="features[]" value="Alloy Wheels"> Alloy Wheels</label>
                <label><input type="checkbox" name="features[]" value="Power Steering"> Power Steering</label>
            </div>
        </div>

        <div class="form-group">
            <label for="images"><i class="fas fa-images"></i> Upload Car Images (Max 5):</label>
            <input type="file" id="images" name="images[]" accept="image/*" multiple>
            <p class="image-help">Please upload clear images of your car's exterior, interior, and dashboard.</p>
        </div>

        <button type="submit"><i class="fas fa-paper-plane"></i> Submit Listing</button>
    </form>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
