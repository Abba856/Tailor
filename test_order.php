<?php
require_once('function.php');
dbconnect();

// Test inserting a simple order
try {
    $stmt = $pdo->prepare("INSERT INTO `order`(`customer`, `description`, `amount`, `paid`, `received_by`, `date_received`, `completed`, `date_collected`, `balance`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $res = $stmt->execute([2, 'Test order', 1000.00, 500.00, 1, '2023-01-01', 'No', '2023-01-10', 500.00]);
    
    if($res) {
        echo "Order inserted successfully. Last insert ID: " . $pdo->lastInsertId();
    } else {
        echo "Failed to insert order.";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>