<?php
$car_slug = 'AudiQ3-bmw';
$page_title = 'AudiQ3 Bmw' . ' - CaroCrate';
$additional_css = ['/assets/css/custom.css'];
$additional_js = [];

/ Try to determine the brand from the car name
$brand = '';
if (strpos('AudiQ3-bmw', '-') !== false) {
    $brand = substr('AudiQ3-bmw', 0, strpos('AudiQ3-bmw', '-'));
}

if (!empty($brand)) {
    $additional_css[] = '/css/brands/' . $brand . '.css';
    $additional_js[] = '/assets/js/brands/' . $brand . '.js';
}

include __DIR__ . '/../includes/header.php';

/ Include the car view
if(file_exists(__DIR__ . '/../views/cars/AudiQ3-bmw.php')) {
    include __DIR__ . '/../views/cars/AudiQ3-bmw.php';
} else {
    echo '<div class="container" style="margin-top: 100px; padding: 20px;">
        <div class="alert alert-warning">
            <h1>AudiQ3 Bmw</h1>
            <p>Car information is currently being updated. Please check back later.</p>
            <a href="/buy.php" class="btn btn-primary">Back to Cars</a>
        </div>
    </div>';
}

include __DIR__ . '/../includes/footer.php';
?>
