<?php
include '../../config/db_config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $member_id = intval($_POST['member_id']);
    $book_id = intval($_POST['book_id']);
    $issue_date = $conn->real_escape_string($_POST['issue_date']);
    $due_date = $conn->real_escape_string($_POST['due_date']);

    // Check if book is available
    $book = $conn->query("SELECT available FROM books WHERE id = $book_id")->fetch_assoc();
    
    if ($book['available'] <= 0) {
        echo json_encode(['success' => false, 'message' => 'Book is not available']);
        exit;
    }

    // Insert borrow record
    $sql = "INSERT INTO borrow_records (book_id, member_id, issue_date, due_date, status) 
            VALUES ($book_id, $member_id, '$issue_date', '$due_date', 'active')";

    if ($conn->query($sql)) {
        // Update book available count
        $conn->query("UPDATE books SET available = available - 1 WHERE id = $book_id");
        
        // Check if book is overdue
        $conn->query("UPDATE borrow_records SET status = 'overdue' 
                     WHERE status = 'active' AND due_date < CURDATE()");
        
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
