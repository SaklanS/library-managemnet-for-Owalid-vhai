<?php
include '../../config/db_config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $author = $conn->real_escape_string($_POST['author']);
    $category = $conn->real_escape_string($_POST['category']);
    $isbn = $conn->real_escape_string($_POST['isbn']);
    $quantity = intval($_POST['quantity']);
    $available = $quantity;

    $sql = "INSERT INTO books (title, author, category, isbn, quantity, available) 
            VALUES ('$title', '$author', '$category', '$isbn', $quantity, $available)";

    if ($conn->query($sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
