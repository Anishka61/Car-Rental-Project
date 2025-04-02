<?php
require_once 'database.php';

class CarModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll($page = 1, $limit = 12, $filters = []) {
        $offset = ($page - 1) * $limit;
        $where = [];
        $params = [];

        // Build WHERE clause based on filters
        if (!empty($filters['brand'])) {
            $where[] = "b.slug = ?";
            $params[] = $filters['brand'];
        }

        if (!empty($filters['type'])) {
            $where[] = "cm.type = ?";
            $params[] = $filters['type'];
        }

        if (!empty($filters['min_price'])) {
            $where[] = "cm.price >= ?";
            $params[] = $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $where[] = "cm.price <= ?";
            $params[] = $filters['max_price'];
        }

        if (!empty($filters['keyword'])) {
            $where[] = "(cm.name LIKE ? OR b.name LIKE ? OR cm.description LIKE ?)";
            $keyword = "%{$filters['keyword']}%";
            $params[] = $keyword;
            $params[] = $keyword;
            $params[] = $keyword;
        }

        $whereClause = $where ? "WHERE " . implode(" AND ", $where) : "";

        // Get total count for pagination
        $countQuery = "SELECT COUNT(*) as total FROM car_models cm 
                      JOIN brands b ON cm.brand_id = b.id 
                      $whereClause";
        $countResult = $this->db->query($countQuery, $params);
        $total = $countResult[0]['total'];

        // Get paginated results
        $query = "SELECT cm.*, b.name as brand_name, b.slug as brand_slug 
                 FROM car_models cm 
                 JOIN brands b ON cm.brand_id = b.id 
                 $whereClause 
                 LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        $cars = $this->db->query($query, $params);

        return [
            'data' => $cars,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'total_pages' => ceil($total / $limit)
        ];
    }

    public function getById($id) {
        $query = "SELECT cm.*, b.name as brand_name, b.slug as brand_slug 
                 FROM car_models cm 
                 JOIN brands b ON cm.brand_id = b.id 
                 WHERE cm.id = ?";
        $params = [$id];

        $result = $this->db->query($query, $params);
        return $result ? $result[0] : false;
    }

    public function getCarBySlug($slug) {
        $query = "SELECT cm.*, b.name as brand_name, b.slug as brand_slug 
                 FROM car_models cm 
                 JOIN brands b ON cm.brand_id = b.id 
                 WHERE cm.slug = ?";
        $params = [$slug];

        $result = $this->db->query($query, $params);
        return $result ? $result[0] : false;
    }

    public function getBrands() {
        $query = "SELECT * FROM brands ORDER BY name";
        return $this->db->query($query);
    }

    public function getTypes() {
        $query = "SELECT DISTINCT type FROM car_models ORDER BY type";
        return $this->db->query($query);
    }
}
