<?php
include '../../config/db_config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $roll_number = $conn->real_escape_string($_POST['roll_number']);
    $department = $conn->real_escape_string($_POST['department']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $email = $conn->real_escape_string($_POST['email']);

    $sql = "INSERT INTO members (name, roll_number, department, contact, email) 
            VALUES ('$name', '$roll_number', '$department', '$contact', '$email')";

    if ($conn->query($sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
