<?php
// backend/api/update_goal.php

require_once 'config.php';

$data = json_decode(file_get_contents("php://input"));

if(isset($data->goal_id) && isset($data->user_id) && isset($data->add_amount)) {
    $goal_id = $data->goal_id;
    $user_id = $data->user_id;
    $add_amount = $data->add_amount;

    try {
        $stmt = $conn->prepare("UPDATE goals SET current_amount = current_amount + :add_amount WHERE id = :goal_id AND user_id = :user_id");
        $stmt->bindParam(':add_amount', $add_amount);
        $stmt->bindParam(':goal_id', $goal_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        echo json_encode(["status" => "success", "message" => "Goal updated successfully"]);
    } catch(PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Missing data parameters"]);
}
?>
