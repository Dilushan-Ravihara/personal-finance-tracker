<?php
// backend/api/add_transaction.php

require_once 'config.php';

$data = json_decode(file_get_contents("php://input"));

if(isset($data->user_id) && isset($data->amount) && isset($data->type) && isset($data->category) && isset($data->date)) {
    
    $user_id = $data->user_id;
    $amount = $data->amount;
    $type = $data->type; // 'Income' or 'Expense'
    $category = $data->category;
    $description = isset($data->description) ? $data->description : '';
    $date = $data->date;

    try {
        $stmt = $conn->prepare("INSERT INTO transactions (user_id, amount, type, category, description, date) VALUES (:user_id, :amount, :type, :category, :description, :date)");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':date', $date);

        if($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Transaction added successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to add transaction"]);
        }
    } catch(PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Missing data"]);
}
?>
