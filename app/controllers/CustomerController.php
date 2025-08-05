<?php
// app/Controllers/CustomerController.php

class CustomerController
{
    public static function dashboard()
    {
        // 1. Ensure user is logged in and is a Customer (role_id = 1)
        if (empty($_SESSION['user_id']) || $_SESSION['user_role'] != 1) {
            header("Location: " . BASE_URL . "/login");
            exit;
        }

        global $pdo;
        $customerId = $_SESSION['user_id'];

        // 2. Fetch summary counts per current status
        $stmt = $pdo->prepare("
            SELECT l.status, COUNT(*) AS count
            FROM repair_requests r
            JOIN request_status_logs l
              ON r.id = l.request_id
            WHERE r.customer_id = ?
              AND l.id = (
                  SELECT MAX(id)
                  FROM request_status_logs
                  WHERE request_id = r.id
              )
            GROUP BY l.status
        ");
        $stmt->execute([$customerId]);
        // returns rows like ['Requested' => 3, 'In Repair' => 1, ...]
        $statusCounts = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        // 3. Load the view
        require __DIR__ . '/../Views/customer/dashboard.php';
    }
}
