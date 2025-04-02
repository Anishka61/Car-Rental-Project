<?php
$car_slug = 'toyota';
$page_title = 'Toyota' . ' - CaroCrate';
$additional_css = ['/assets/css/custom.css'];
$additional_js = [];

// Try to determine the brand from the car name
$brand = '';
if (strpos('toyota', '-') !== false) {
    $brand = substr('toyota', 0, strpos('toyota', '-'));
}

if (!empty($brand)) {
    $additional_css[] = '/assets/css/brands/' . $brand . '.css';
    $additional_js[] = '/assets/js/brands/' . $brand . '.js';
}

include '/home/baby/workflow/projects/car_node/php_project/includes/header.php';

// Include the car view
if(file_exists('/home/baby/workflow/projects/car_node/php_project/views/cars/toyota.php')) {
    include '/home/baby/workflow/projects/car_node/php_project/views/cars/toyota.php';
} else {
    echo '<div class="container" style="margin-top: 100px; padding: 20px;">
        <div class="alert alert-warning">
            <h1>Toyota</h1>
            <p>Car information is currently being updated. Please check back later.</p>
            <a href="/buy.php" class="btn btn-primary">Back to Cars</a>
        </div>
    </div>';
}

include '/home/baby/workflow/projects/car_node/php_project/includes/footer.php';
?>
