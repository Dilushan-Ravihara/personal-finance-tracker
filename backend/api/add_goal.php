<?php
// backend/api/add_goal.php

require_once 'config.php';

$data = json_decode(file_get_contents("php://input"));

if(isset($data->user_id) && isset($data->title) && isset($data->target_amount)) {
    $user_id = $data->user_id;
    $title = $data->title;
    $target_amount = $data->target_amount;
    $deadline = isset($data->deadline) ? $data->deadline : null;

    try {
        $stmt = $conn->prepare("INSERT INTO goals (user_id, title, target_amount, deadline) VALUES (:user_id, :title, :target_amount, :deadline)");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':target_amount', $target_amount);
        $stmt->bindParam(':deadline', $deadline);
        
        $stmt->execute();
        
        echo json_encode(["status" => "success", "message" => "Goal created successfully"]);
    } catch(PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Missing data for goal"]);
}
?>
