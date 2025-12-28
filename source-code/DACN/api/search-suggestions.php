<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$query = isset($_GET['q']) ? trim($_GET['q']) : '';

if (strlen($query) < 2) {
    echo json_encode([]);
    exit;
}

try {
    $db = Database::getInstance()->getConnection();
    
    // Search for books matching the query (PDO syntax)
    $sql = "SELECT id, title, author, slug, image 
            FROM books 
            WHERE status = 'active' 
            AND (title LIKE :search1 OR author LIKE :search2)
            ORDER BY title ASC
            LIMIT 8";
    
    $searchTerm = '%' . $query . '%';
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':search1', $searchTerm, PDO::PARAM_STR);
    $stmt->bindParam(':search2', $searchTerm, PDO::PARAM_STR);
    $stmt->execute();
    
    $suggestions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($suggestions);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
