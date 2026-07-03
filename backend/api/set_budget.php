<?php
// backend/api/set_budget.php

require_once 'config.php';

$data = json_decode(file_get_contents("php://input"));

if(isset($data->user_id) && isset($data->monthly_limit) && isset($data->month) && isset($data->year)) {
    $user_id = $data->user_id;
    $monthly_limit = $data->monthly_limit;
    $month = $data->month;
    $year = $data->year;

    try {
        // Check if budget exists for the month
        $stmtCheck = $conn->prepare("SELECT id FROM budget WHERE user_id = :user_id AND month = :month AND year = :year");
        $stmtCheck->bindParam(':user_id', $user_id);
        $stmtCheck->bindParam(':month', $month);
        $stmtCheck->bindParam(':year', $year);
        $stmtCheck->execute();

        if($stmtCheck->rowCount() > 0) {
            // Update existings
            $stmtUpdate = $conn->prepare("UPDATE budget SET monthly_limit = :monthly_limit WHERE user_id = :user_id AND month = :month AND year = :year");
            $stmtUpdate->bindParam(':monthly_limit', $monthly_limit);
            $stmtUpdate->bindParam(':user_id', $user_id);
            $stmtUpdate->bindParam(':month', $month);
            $stmtUpdate->bindParam(':year', $year);
            $stmtUpdate->execute();
            echo json_encode(["status" => "success", "message" => "Budget updated successfully"]);
        } else {
            // Insert new
            $stmtInsert = $conn->prepare("INSERT INTO budget (user_id, monthly_limit, month, year) VALUES (:user_id, :monthly_limit, :month, :year)");
            $stmtInsert->bindParam(':user_id', $user_id);
            $stmtInsert->bindParam(':monthly_limit', $monthly_limit);
            $stmtInsert->bindParam(':month', $month);
            $stmtInsert->bindParam(':year', $year);
            $stmtInsert->execute();
            echo json_encode(["status" => "success", "message" => "Budget set successfully"]);
        }
    } catch(PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Missing data"]);
}
?>
