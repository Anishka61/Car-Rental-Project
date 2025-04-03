<?php
require_once 'database.php';

class CarListingModel {

    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function create($user_id, $make, $model, $year, $mileage, $price, $contact, $description , $engine, $transmission,$fuel_type,$color,$seats = null) {
        try{
        $query = "INSERT INTO car_listings 
                 (user_id, make, model, year, mileage, price, contact, description, engine, transmission, fuel_type, color, seats) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $params = [$user_id, $make, $model, $year, $mileage, $price, $contact, $description, $engine, $transmission,$fuel_type,$color,$seats];

        return $this->db->execute($query, $params) ? $this->db->lastInsertId() : false;
        }catch (Exception $e) {
            echo "Error: " . $e->getMessage();
            
        }
    }

   public function getAll($page = 1, $limit = 12, $filters = []) {
    $offset = ($page - 1) * $limit;
    $limit = (int)$limit;
    $offset = (int)$offset;
    $where = [];
    $params = [];

    if (!empty($filters['make'])) {
        $where[] = "make = ?";
        $params[] = $filters['make'];
    }

    if (!empty($filters['type'])) {
        $where[] = "fuel_type = ?";
        $params[] = $filters['type'];
    }

    if (!empty($filters['keyword'])) {
        $where[] = "(make LIKE ? OR model LIKE ? OR description LIKE ?)";
        $keyword = "%{$filters['keyword']}%";
        array_push($params, $keyword, $keyword, $keyword);
    }
    
    if (!empty($filters['min_price'])) {
        $where[] = "price >= ?";
        $params[] = $filters['min_price'];
    }
    
    if (!empty($filters['max_price'])) {
        $where[] = "price <= ?";
        $params[] = $filters['max_price'];
    }

    $whereClause = $where ? "WHERE " . implode(" AND ", $where) : "";

    // Get total count
    $countQuery = "SELECT COUNT(*) as total FROM car_listings $whereClause";
    $countResult = $this->db->query($countQuery, $params);
    
    if (!$countResult) {
        return [
            'data' => [],
            'total' => 0,
            'page' => $page,
            'limit' => $limit,
            'total_pages' => 0
        ];
    }

    $total = $countResult[0]['total'];

    // Get paginated results
    $query = "SELECT cl.*, 
             (SELECT image_path FROM car_images WHERE car_listing_id = cl.id LIMIT 1) as primary_image
             FROM car_listings cl 
             $whereClause 
             ORDER BY created_at DESC 
             LIMIT $limit OFFSET $offset";
    
              
    
    $listings = $this->db->query($query, $params);
    
    // Return empty array if query fails
    if (!$listings) {
        $listings = [];
    }

    // Get features for each listing
    foreach ($listings as &$listing) {
        $listing['features'] = $this->getFeatures($listing['id']);
    }

    return [
        'data' => $listings,
        'total' => $total,
        'page' => $page,
        'limit' => $limit,
        'total_pages' => ceil($total / $limit)
    ];
}

    public function getById($id) {
        // Get listing details
        $query = "SELECT cl.*, u.name as user_name, u.email as user_email 
                 FROM car_listings cl
                 JOIN users u ON cl.user_id = u.id
                 WHERE cl.id = ?";
        $params = [$id];

        $result = $this->db->query($query, $params);
        if (!$result) return false;

        $listing = $result[0];

        // Get images
        $listing['images'] = $this->getImages($id);

        // Get features
        $listing['features'] = $this->getFeatures($id);

        return $listing;
    }

    public function getByUserId($user_id) {
        $query = "SELECT * FROM car_listings WHERE user_id = ? ORDER BY created_at DESC";
        $params = [$user_id];

        $listings = $this->db->query($query, $params);

        // Add images and features to each listing
        foreach ($listings as &$listing) {
            $listing['images'] = $this->getImages($listing['id']);
            $listing['features'] = $this->getFeatures($listing['id']);
        }

        return $listings;
    }

    public function updateStatus($id, $status) {
        $query = "UPDATE car_listings SET status = ? WHERE id = ?";
        $params = [$status, $id];

        return $this->db->execute($query, $params);
    }

    public function delete($id) {
        // First delete associated images and features
        $this->db->execute("DELETE FROM car_images WHERE car_listing_id = ?", [$id]);
        $this->db->execute("DELETE FROM car_features WHERE car_listing_id = ?", [$id]);

        // Then delete the listing
        $query = "DELETE FROM car_listings WHERE id = ?";
        $params = [$id];

        return $this->db->execute($query, $params);
    }

    public function addImage($car_listing_id, $image_path) {
        $query = "INSERT INTO car_images (car_listing_id, image_path) VALUES (?, ?)";
        $params = [$car_listing_id, $image_path];

        return $this->db->execute($query, $params);
    }

    public function addFeature($car_listing_id, $feature) {
        $query = "INSERT INTO car_features (car_listing_id, feature) VALUES (?, ?)";
        $params = [$car_listing_id, $feature];

        return $this->db->execute($query, $params);
    }

   public function getFeatures($car_listing_id) {
    $query = "SELECT feature FROM car_features WHERE car_listing_id = ?";
    $result = $this->db->query($query, [$car_listing_id]);
    return $result ? array_column($result, 'feature') : [];
}

public function getImages($car_listing_id) {
    $query = "SELECT image_path FROM car_images WHERE car_listing_id = ? ORDER BY id";
    $result = $this->db->query($query, [$car_listing_id]);
    return $result ? array_column($result, 'image_path') : [];
}
}
