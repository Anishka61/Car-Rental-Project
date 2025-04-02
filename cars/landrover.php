<?php
$car_slug = 'landrover';
$page_title = 'Landrover' . ' - CaroCrate';
$additional_css = ['/css/custom.css'];
$additional_js = [];

/ Try to determine the brand from the car name
$brand = '';
if (strpos('landrover', '-') !== false) {
    $brand = substr('landrover', 0, strpos('landrover', '-'));
}

if (!empty($brand)) {
    $additional_css[] = '/css/brands/' . $brand . '.css';
    $additional_js[] = '/assets/js/brands/' . $brand . '.js';
}

include __DIR__ . '/../includes/header.php';

/ Include the car view
if(file_exists(__DIR__ . '/../views/cars/landrover.php')) {
    include __DIR__ . '/../views/cars/landrover.php';
} else {
    echo '<div class="container" style="margin-top: 100px; padding: 20px;">
        <div class="alert alert-warning">
            <h1>Landrover</h1>
            <p>Car information is currently being updated. Please check back later.</p>
            <a href="/buy.php" class="btn btn-primary">Back to Cars</a>
        </div>
    </div>';
}

include __DIR__ . '/../includes/footer.php';
?>
