<?php
$car_slug = 'BMW M2';
$page_title = 'BMW M2' . ' - CaroCrate';
$additional_css = ['/css/custom.css'];
$additional_js = [];

/ Try to determine the brand from the car name
$brand = '';
if (strpos('BMW M2', '-') !== false) {
    $brand = substr('BMW M2', 0, strpos('BMW M2', '-'));
}

if (!empty($brand)) {
    $additional_css[] = '/css/brands/' . $brand . '.css';
    $additional_js[] = '/assets/js/brands/' . $brand . '.js';
}

include __DIR__ . '/../includes/header.php';

/ Include the car view
if(file_exists(__DIR__ . '/../views/cars/BMW M2.php')) {
    include __DIR__ . '/../views/cars/BMW M2.php';
} else {
    echo '<div class="container" style="margin-top: 100px; padding: 20px;">
        <div class="alert alert-warning">
            <h1>BMW M2</h1>
            <p>Car information is currently being updated. Please check back later.</p>
            <a href="/buy.php" class="btn btn-primary">Back to Cars</a>
        </div>
    </div>';
}

include __DIR__ . '/../includes/footer.php';
?><!--?php
$car_slug = 'BMW M2';
$page_title = 'BMW M2' . ' - CaroCrate';
$additional_css = ['/css/custom.css'];
$additional_js = [];

/ Try to determine the brand from the car name
$brand = '';
if (strpos('BMW M2', '-') !== false) {
    $brand = substr('BMW M2', 0, strpos('BMW M2', '-'));
}

if (!empty($brand)) {
    $additional_css[] = '/css/brands/' . $brand . '.css';
    $additional_js[] = '/assets/js/brands/' . $brand . '.js';
}

include __DIR__ . '/../includes/header.php';

/ Include the car view
if(file_exists(__DIR__ . '/../views/cars/BMW M2.php')) {
    include __DIR__ . '/../views/cars/BMW M2.php';
} else {
    echo '<div class="container" style="margin-top: 100px; padding: 20px;"--><html><head></head><body><div class="alert alert-warning">
            <h1>BMW M2</h1>
            <p>Car information is currently being updated. Please check back later.</p>
            <a href="/buy.php" class="btn btn-primary">Back to Cars</a>
        </div>
    ';
}

include __DIR__ . '/../includes/footer.php';
?&gt;
</body></html>