<?php
// cashier/get_receipt.php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

if (!is_logged_in()) {
    header('HTTP/1.1 401 Unauthorized');
    exit();
}

if (!isset($_GET['sale_id'])) {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['error' => 'Sale ID is required']);
    exit();
}

$sale_id = (int)$_GET['sale_id'];

// Fetch sale details
$sale_sql = "SELECT s.id, s.sale_date, s.total, s.amount_paid, s.balance, s.payment_method, 
                    c.name AS customer_name, 
                    u.full_name AS cashier,
                    st.store_name, st.store_location, st.contact_info AS store_contact
             FROM sales s
             LEFT JOIN customers c ON s.customer_id = c.id
             JOIN users u ON s.cashier_id = u.id
             JOIN stores st ON s.store_id = st.id
             WHERE s.id = ?";
$stmt = $conn->prepare($sale_sql);
$stmt->bind_param("i", $sale_id);
$stmt->execute();
$sale_result = $stmt->get_result();

if (!$sale_result || $sale_result->num_rows === 0) {
    header('HTTP/1.1 404 Not Found');
    echo json_encode(['error' => 'Sale not found']);
    exit();
}

$sale = $sale_result->fetch_assoc();

// Fetch sale items
$items_sql = "SELECT product_id, product_name, quantity, price, unit 
              FROM sale_items 
              WHERE sale_id = ?";
$stmt = $conn->prepare($items_sql);
$stmt->bind_param("i", $sale_id);
$stmt->execute();
$items_result = $stmt->get_result();
$items = [];

while ($item = $items_result->fetch_assoc()) {
    $items[] = [
        'product_id' => $item['product_id'],
        'product_name' => $item['product_name'],
        'quantity' => $item['quantity'],
        'price' => $item['price'],
        'unit' => $item['unit']
    ];
}

// Format amount in words
function amountInWords($number) {
    $ones = ['','one','two','three','four','five','six','seven','eight','nine'];
    $tens = ['','','twenty','thirty','forty','fifty','sixty','seventy','eighty','ninety'];
    $teens = ['ten','eleven','twelve','thirteen','fourteen','fifteen','sixteen','seventeen','eighteen','nineteen'];
    
    $words = '';
    $number = (float)$number;
    $whole = floor($number);
    $fraction = round(($number - $whole) * 100);
    
    if ($whole > 0) {
        // Handle whole part
        if ($whole >= 1000000) {
            $millions = floor($whole / 1000000);
            $words .= amountInWords($millions) . ' million ';
            $whole %= 1000000;
        }
        
        if ($whole >= 1000) {
            $thousands = floor($whole / 1000);
            $words .= amountInWords($thousands) . ' thousand ';
            $whole %= 1000;
        }
        
        if ($whole >= 100) {
            $hundreds = floor($whole / 100);
            $words .= $ones[$hundreds] . ' hundred ';
            $whole %= 100;
        }
        
        if ($whole >= 20) {
            $tens_digit = floor($whole / 10);
            $words .= $tens[$tens_digit] . ' ';
            $whole %= 10;
        } elseif ($whole >= 10) {
            $words .= $teens[$whole - 10] . ' ';
            $whole = 0;
        }
        
        if ($whole > 0) {
            $words .= $ones[$whole] . ' ';
        }
        
        $words .= 'Naira ';
    }
    
    // Handle fraction (cents)
    if ($fraction > 0) {
        $words .= 'and ' . $fraction . ' Kobo';
    }
    
    return trim($words);
}

// Format currency with commas
function formatCurrency($amount) {
    return '₦' . number_format($amount, 2);
}

$sale['amount_in_words'] = amountInWords($sale['total']);
$sale['items'] = $items;

// Format all currency values
$sale['total_formatted'] = formatCurrency($sale['total']);
$sale['amount_paid_formatted'] = formatCurrency($sale['amount_paid']);
$sale['balance_formatted'] = formatCurrency(abs($sale['balance']));

header('Content-Type: application/json');
echo json_encode($sale);