<?php
include '../../config/db_config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);

    $sql = "UPDATE borrow_records 
            SET return_date = CURDATE(), status = 'returned' 
            WHERE id = $id";

    if ($conn->query($sql)) {
        // Get book_id to update available count
        $book_id = $conn->query("SELECT book_id FROM borrow_records WHERE id = $id")->fetch_assoc()['book_id'];
        $conn->query("UPDATE books SET available = available + 1 WHERE id = $book_id");
        
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
