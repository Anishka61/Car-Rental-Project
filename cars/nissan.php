<?php
$car_slug = 'nissan';
$page_title = 'Nissan' . ' - CaroCrate';
$additional_css = ['/css/custom.css'];
$additional_js = [];

/ Try to determine the brand from the car name
$brand = '';
if (strpos('nissan', '-') !== false) {
    $brand = substr('nissan', 0, strpos('nissan', '-'));
}

if (!empty($brand)) {
    $additional_css[] = '/css/brands/' . $brand . '.css';
    $additional_js[] = '/assets/js/brands/' . $brand . '.js';
}

include __DIR__ . '/../includes/header.php';

/ Include the car view
if(file_exists(__DIR__ . '/../views/cars/nissan.php')) {
    include __DIR__ . '/../views/cars/nissan.php';
} else {
    echo '<div class="container" style="margin-top: 100px; padding: 20px;">
        <div class="alert alert-warning">
            <h1>Nissan</h1>
            <p>Car information is currently being updated. Please check back later.</p>
            <a href="/buy.php" class="btn btn-primary">Back to Cars</a>
        </div>
    </div>';
}

include __DIR__ . '/../includes/footer.php';
?>
