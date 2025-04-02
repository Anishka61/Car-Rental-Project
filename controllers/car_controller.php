<?php

//session_save_path('../sessions');
session_start();
require_once '../models/car_model.php';

// Handle car-related requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    
    // Get all cars with filters
    if ($action === 'list') {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 12;
        
        // Collect filters
        $filters = [];
        
        if (!empty($_GET['brand'])) {
            $filters['brand'] = $_GET['brand'];
        }
        
        if (!empty($_GET['type'])) {
            $filters['type'] = $_GET['type'];
        }
        
        if (!empty($_GET['min_price'])) {
            $filters['min_price'] = (float)$_GET['min_price'];
        }
        
        if (!empty($_GET['max_price'])) {
            $filters['max_price'] = (float)$_GET['max_price'];
        }
        
        if (!empty($_GET['keyword'])) {
            $filters['keyword'] = $_GET['keyword'];
        }
        
        // Get cars
        $car_model = new CarModel();
        $result = $car_model->getAll($page, $limit, $filters);
        
        // Return as JSON
        header('Content-Type: application/json');
        echo json_encode($result);
        exit;
    }
    
    // Get car by ID
    if ($action === 'get') {
        $id = $_GET['id'] ?? 0;
        
        if (empty($id)) {
            http_response_code(400);
            echo json_encode(['message' => 'Car ID is required']);
            exit;
        }
        
        $car_model = new CarModel();
        $car = $car_model->getById($id);
        
        if ($car) {
            header('Content-Type: application/json');
            echo json_encode($car);
            exit;
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Car not found']);
            exit;
        }
    }
    
    // Get car by slug
    if ($action === 'get_by_slug') {
        $slug = $_GET['slug'] ?? '';
        
        if (empty($slug)) {
            http_response_code(400);
            echo json_encode(['message' => 'Car slug is required']);
            exit;
        }
        
        $car_model = new CarModel();
        $car = $car_model->getCarBySlug($slug);
        
        if ($car) {
            header('Content-Type: application/json');
            echo json_encode($car);
            exit;
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Car not found']);
            exit;
        }
    }
}

// Handle POST requests for search and filtering
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    // Search for cars
    if ($action === 'search') {
        $keyword = $_POST['keyword'] ?? '';
        $type = $_POST['type'] ?? '';
        $brand = $_POST['brand'] ?? '';
        $price_range = $_POST['price_range'] ?? '';
        
        $filters = [
            'keyword' => $keyword,
            'type' => $type,
            'brand' => $brand
        ];
        
        // Handle price range
        if (!empty($price_range)) {
            list($min, $max) = explode('-', $price_range);
            $filters['min_price'] = $min;
            $filters['max_price'] = $max;
        }
        
        $car_model = new CarModel();
        $results = $car_model->getAll(1, 20, $filters);
        
        header('Content-Type: application/json');
        echo json_encode($results);
        exit;
    }
}

// Redirect to home page if accessed directly or method not allowed
header('Location: /index.php');
exit;
