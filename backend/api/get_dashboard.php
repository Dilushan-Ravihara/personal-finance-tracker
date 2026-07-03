<?php
// backend/api/get_dashboard.php

require_once 'config.php';

$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : null;
$month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');
$year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

if($user_id) {
    try {
        // Total Balance
        $stmtBalance = $conn->prepare("SELECT SUM(CASE WHEN type = 'Income' THEN amount ELSE -amount END) as total_balance FROM transactions WHERE user_id = :user_id");
        $stmtBalance->bindParam(':user_id', $user_id);
        $stmtBalance->execute();
        $totalBalance = $stmtBalance->fetch(PDO::FETCH_ASSOC)['total_balance'] ?? 0;

        // Monthly Income
        $stmtIncome = $conn->prepare("SELECT SUM(amount) as monthly_income FROM transactions WHERE user_id = :user_id AND type = 'Income' AND MONTH(date) = :month AND YEAR(date) = :year");
        $stmtIncome->bindParam(':user_id', $user_id);
        $stmtIncome->bindParam(':month', $month, PDO::PARAM_INT);
        $stmtIncome->bindParam(':year', $year, PDO::PARAM_INT);
        $stmtIncome->execute();
        $monthlyIncome = $stmtIncome->fetch(PDO::FETCH_ASSOC)['monthly_income'] ?? 0;

        // Monthly Expense
        $stmtExpense = $conn->prepare("SELECT SUM(amount) as monthly_expense FROM transactions WHERE user_id = :user_id AND type = 'Expense' AND MONTH(date) = :month AND YEAR(date) = :year");
        $stmtExpense->bindParam(':user_id', $user_id);
        $stmtExpense->bindParam(':month', $month, PDO::PARAM_INT);
        $stmtExpense->bindParam(':year', $year, PDO::PARAM_INT);
        $stmtExpense->execute();
        $monthlyExpense = $stmtExpense->fetch(PDO::FETCH_ASSOC)['monthly_expense'] ?? 0;

        // Monthly Budget
        $stmtBudget = $conn->prepare("SELECT monthly_limit FROM budget WHERE user_id = :user_id AND month = :month AND year = :year");
        $stmtBudget->bindParam(':user_id', $user_id);
        $stmtBudget->bindParam(':month', $month, PDO::PARAM_INT);
        $stmtBudget->bindParam(':year', $year, PDO::PARAM_INT);
        $stmtBudget->execute();
        $budgetRow = $stmtBudget->fetch(PDO::FETCH_ASSOC);
        $monthlyLimit = $budgetRow ? $budgetRow['monthly_limit'] : 0;
        
        $budgetRemaining = $monthlyLimit - $monthlyExpense;

        echo json_encode([
            "status" => "success",
            "data" => [
                "total_balance" => $totalBalance,
                "monthly_income" => $monthlyIncome,
                "monthly_expense" => $monthlyExpense,
                "monthly_limit" => $monthlyLimit,
                "budget_remaining" => $budgetRemaining
            ]
        ]);
        
    } catch(PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
     echo json_encode(["status" => "error", "message" => "User ID missing"]);
}
?>
