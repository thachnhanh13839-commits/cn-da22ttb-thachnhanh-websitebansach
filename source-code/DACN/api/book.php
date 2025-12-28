<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Book.php';

header('Content-Type: application/json');

$bookModel = new Book();
$book = null;

if (isset($_GET['id'])) {
    $bookId = (int)$_GET['id'];
    if ($bookId > 0) {
        $book = $bookModel->getBookById($bookId);
    }
} elseif (isset($_GET['slug'])) {
    $slug = $_GET['slug'];
    $book = $bookModel->getBookBySlug($slug);
}

if (!$book) {
    http_response_code(404);
    echo json_encode(['error' => 'Book not found']);
    exit;
}

echo json_encode($book);
