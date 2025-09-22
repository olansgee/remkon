<?php
// cashier/get_sales.php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

if (!is_logged_in()) {
    header('HTTP/1.1 401 Unauthorized');
    exit();
}

// Get parameters
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query
$sql = "SELECT SQL_CALC_FOUND_ROWS 
            s.id, s.sale_date, s.total, s.amount_paid, s.balance, s.payment_method, 
            c.name AS customer_name, 
            u.full_name AS cashier
        FROM sales s
        LEFT JOIN customers c ON s.customer_id = c.id
        JOIN users u ON s.cashier_id = u.id
        WHERE s.store_id = ? AND s.sale_date BETWEEN ? AND ? ";

$params = [$_SESSION['store_id'], $start_date, $end_date];
$types = "iss";

// Add search condition
if (!empty($search)) {
    $sql .= " AND (s.id LIKE ? OR c.name LIKE ? OR u.full_name LIKE ?) ";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "sss";
}

$sql .= " ORDER BY s.sale_date DESC LIMIT ? OFFSET ?";
$types .= "ii";
$params[] = $limit;
$params[] = $offset;

// Prepare and execute query
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$sales = [];

while ($sale = $result->fetch_assoc()) {
    $sales[] = $sale;
}

// Get total count
$totalResult = $conn->query("SELECT FOUND_ROWS() AS total");
$totalRow = $totalResult->fetch_assoc();
$totalSales = $totalRow['total'];
$totalPages = ceil($totalSales / $limit);

$response = [
    'sales' => $sales,
    'pagination' => [
        'current_page' => $page,
        'total_pages' => $totalPages,
        'total_sales' => $totalSales
    ]
];

header('Content-Type: application/json');
echo json_encode($response);