<?php
// backend/api/get_transactions.php

require_once 'config.php';

$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : null;

if($user_id) {
    try {
        $stmt = $conn->prepare("SELECT * FROM transactions WHERE user_id = :user_id ORDER BY date DESC, id DESC");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(["status" => "success", "data" => $transactions]);
    } catch(PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "User ID missing"]);
}
?>
