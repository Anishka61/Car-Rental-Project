<?php

//session_save_path('../sessions');
session_start();
require_once '../models/car_listing_model.php';

// 1. First determine if this is an API request
$isApiRequest = strpos($_SERVER['REQUEST_URI'], '/api/') === 0;

// 2. Handle authentication (skip for GET requests and API endpoints)
if (!isset($_SESSION['user_id']) && $_SERVER['REQUEST_METHOD'] !== 'GET' && !$isApiRequest) {
    http_response_code(401);
    echo json_encode(['message' => 'Unauthorized']);
    exit;
}

// 3. Parse the request URI for API endpoints
if ($isApiRequest) {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $parts = explode('/', trim($uri, '/'));
    
    // API route: /api/cars/sell/{id}
    if (count($parts) >= 4 && $parts[1] === 'cars' && $parts[2] === 'sell') {
        $_GET['action'] = 'get';
        $_GET['id'] = $parts[3];
        $_GET['user_listing'] = true;
    } 
    // API route: /api/cars/{id}
    elseif (count($parts) >= 3 && $parts[1] === 'cars') {
        $_GET['action'] = 'get';
        $_GET['id'] = $parts[2];
    }
    // API route: /api/cars
    elseif (count($parts) >= 2 && $parts[1] === 'cars') {
        $_GET['action'] = 'list';
        $_GET['page'] = $_GET['page'] ?? 1;
        $_GET['limit'] = $_GET['limit'] ?? 12;
        $_GET['make'] = $_GET['brand'] ?? null;
        $_GET['minPrice'] = $_GET['minPrice'] ?? null;
        $_GET['maxPrice'] = $_GET['maxPrice'] ?? null;
        $_GET['keyword'] = $_GET['keyword'] ?? null;
        $_GET['fuelType'] = $_GET['fuelType'] ?? null;
    }
}

// Handle car listing requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    // Create new car listing
    if ($action === 'create') {
        $user_id = $_SESSION['user_id'];
        $make = $_POST['make'] ?? '';
        $model = $_POST['model'] ?? '';
        $year = $_POST['year'] ?? '';
        $mileage = $_POST['mileage'] ?? '';
        $price = $_POST['price'] ?? '';
        $contact = $_POST['contact'] ?? '';
        $description = $_POST['description'] ?? '';
        $features = $_POST['features'] ?? [];
        $engine = $_POST['engine'] ?? '';
        $transmission = $_POST['transmission'] ?? '';
        $fuel_type = $_POST['fuel_type'] ?? '';
        $color = $_POST['color'] ?? '';
        $seats = $_POST['seats'] ?? '';



        // Basic validation
        if (empty($make) || empty($model) || empty($year) || empty($mileage) || empty($price) || empty($contact)) {
            $_SESSION['sell_error'] = 'Please fill in all required fields';
            header('Location: /sell.php');
            exit;
        }
        try{
        $car_listing_model = new CarListingModel();
        $listing_id = $car_listing_model->create($user_id, $make, $model, $year, $mileage, $price, $contact, $description, $engine, $transmission, $fuel_type, $color, $seats);
    } catch (Exception $e) {
    error_log($e->getMessage());
    echo "Error: " . $e->getMessage();
    exit;
    }

// At the start of your upload script
$upload_dir = dirname(__DIR__) . '/uploads';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}
        if ($listing_id) {
            // Add features if provided
            if (!empty($features) && is_array($features)) {
                foreach ($features as $feature) {
                    $car_listing_model->addFeature($listing_id, $feature);
                }
            }
            
            // Handle image uploads
            if (!empty($_FILES['images']['name'][0])) {
                $uploaded_images = [];
                $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
                $max_size = 5 * 1024 * 1024; // 5MB
                
                for ($i = 0; $i < count($_FILES['images']['name']); $i++) {
                    $file_name = $_FILES['images']['name'][$i];
                    $file_tmp = $_FILES['images']['tmp_name'][$i];
                    $file_size = $_FILES['images']['size'][$i];
                    $file_type = $_FILES['images']['type'][$i];
                    
                    // Validate file type and size
                    if (!in_array($file_type, $allowed_types) || $file_size > $max_size) {
                        continue;
                    }
                    
                    // Generate unique filename
                    $file_name_parts = explode('.', $file_name);
                    $file_ext = strtolower(end($file_name_parts));
                    $new_file_name = 'car_' . $listing_id . '_' . uniqid() . '.' . $file_ext;
                    $upload_path = $upload_dir . "/" . $new_file_name;
                    
                    // Upload the file
                    if (move_uploaded_file($file_tmp, $upload_path)) {
                        // Add image to database
                        $image_path = '/uploads/' . $new_file_name;
                        $car_listing_model->addImage($listing_id, $image_path);
                        $uploaded_images[] = $image_path;
                    }
                }
                
                $_SESSION['uploaded_images'] = $uploaded_images;
            }
            
            $_SESSION['sell_success'] = 'Your car has been listed successfully!';
            header('Location: /sell.php?success=1');
            exit;
        } else{
            $_SESSION['sell_error'] = 'Failed to create car listing';
            header('Location: /sell.php');
            exit;
        }
    }
    
    // Update car listing status
    if ($action === 'update_status') {
        $listing_id = $_POST['listing_id'] ?? 0;
        $status = $_POST['status'] ?? '';
        
        if (empty($listing_id) || empty($status)) {
            http_response_code(400);
            echo json_encode(['message' => 'Listing ID and status are required']);
            exit;
        }
        
        // Get the listing to check if user is the owner
        $car_listing_model = new CarListingModel();
        $listing = $car_listing_model->getById($listing_id);
        
        if (!$listing) {
            http_response_code(404);
            echo json_encode(['message' => 'Listing not found']);
            exit;
        }
        
        // Check if user is the owner or admin
        if ($listing['user_id'] != $_SESSION['user_id'] && !$_SESSION['is_admin']) {
            http_response_code(403);
            echo json_encode(['message' => 'You are not authorized to update this listing']);
            exit;
        }
        
        // Update status
        $result = $car_listing_model->updateStatus($listing_id, $status);
        
        if ($result) {
            echo json_encode(['message' => 'Listing status updated successfully']);
            exit;
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Failed to update listing status']);
            exit;
        }
    }
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    
    // Get all car listings with filters
   // In the GET list action:
if ($action === 'list') {
    // Turn off error display
    ini_set('display_errors', 0);
    error_reporting(0);
    
    try {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 12;
        
        $filters = [
            'make' => $_GET['make'] ?? null,
            'max_price' => $_GET['maxPrice'] ?? null,
            'min_price' => $_GET['minPrice'] ?? null,
            'keyword' => $_GET['keyword'] ?? null,
            'type'=> $_GET['fuelType']??null,
        ];
        
        $car_listing_model = new CarListingModel();
        $result = $car_listing_model->getAll($page, $limit, $filters);
        
        // Ensure we don't have any output before this
        ob_clean();
        header('Content-Type: application/json');
        echo json_encode($result);
        exit;
        
    } catch (Exception $e) {
        ob_clean();
        header('Content-Type: application/json');
        http_response_code(500);
        echo json_encode([
            'error' => 'Server error',
            'message' => $e->getMessage()
        ]);
        exit;
    }
}
    
    // Get car listing by ID
   if ($action === 'get') {
    $id = $_GET['id'] ?? 0;
    
    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['message' => 'Listing ID is required']);
        exit;
    }
    
    $car_listing_model = new CarListingModel();
    $listing = $car_listing_model->getById($id);
    
    if ($listing) {
        $response = [
            'id' => $listing['id'],
            'make' => $listing['make'],
            'model' => $listing['model'],
            'year' => $listing['year'],
            'mileage' => $listing['mileage'],
            'price' => $listing['price'],
            'contact' => $listing['contact'],
            'description' => $listing['description'],
            'features' => $car_listing_model->getFeatures($id),
            'images' => $car_listing_model->getImages($id),
            'engine' => $listing['engine'],
            'transmission' => $listing['transmission'],
            'fuel_type' => $listing['fuel_type'],
            'color' => $listing['color'],
            'seats' => $listing['seats']
        ];
        
               
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    } else {
        http_response_code(404);
        echo json_encode(['message' => 'Listing not found']);
        exit;
    }
}    
    // Get car listings by user ID
    if ($action === 'get_by_user') {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['message' => 'Unauthorized']);
            exit;
        }
        
        $user_id = $_SESSION['user_id'];
        
        $car_listing_model = new CarListingModel();
        $listings = $car_listing_model->getByUserId($user_id);
        
        header('Content-Type: application/json');
        echo json_encode($listings);
        exit;
    }
}

// Handle DELETE requests
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['message' => 'Unauthorized']);
        exit;
    }
    
    $id = $_GET['id'] ?? 0;
    
    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['message' => 'Listing ID is required']);
        exit;
    }
    
    // Get the listing to check if user is the owner
    $car_listing_model = new CarListingModel();
    $listing = $car_listing_model->getById($id);
    
    if (!$listing) {
        http_response_code(404);
        echo json_encode(['message' => 'Listing not found']);
        exit;
    }
    
    // Check if user is the owner or admin
    if ($listing['user_id'] != $_SESSION['user_id'] && !$_SESSION['is_admin']) {
        http_response_code(403);
        echo json_encode(['message' => 'You are not authorized to delete this listing']);
        exit;
    }
    
    // Delete listing
    $result = $car_listing_model->delete($id);
    
    if ($result) {
        echo json_encode(['message' => 'Listing deleted successfully']);
        exit;
    } else {
        http_response_code(500);
        echo json_encode(['message' => 'Failed to delete listing']);
        exit;
    }
}

// Redirect to home page if accessed directly or method not allowed
header('Location: /index.php');
exit;
