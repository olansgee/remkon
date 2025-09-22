<?php
// cashier/get_sales.php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

if (!is_logged_in()) {
    header('HTTP/1.1 401 Unauthorized');
    exit();
}

$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Fetch sales within date range
$sql = "SELECT s.id, s.sale_date, s.total, s.amount_paid, s.balance, s.payment_method, 
               c.name AS customer_name, 
               u.full_name AS cashier
        FROM sales s
        LEFT JOIN customers c ON s.customer_id = c.id
        JOIN users u ON s.cashier_id = u.id
        WHERE s.store_id = ? AND s.sale_date BETWEEN ? AND ?
        ORDER BY s.sale_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iss", $_SESSION['store_id'], $start_date, $end_date);
$stmt->execute();
$result = $stmt->get_result();
$sales = [];

while ($sale = $result->fetch_assoc()) {
    $sales[] = $sale;
}

header('Content-Type: application/json');
echo json_encode($sales);