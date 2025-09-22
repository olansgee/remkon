<?php
// cashier/pos.php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

if (!is_logged_in() || !has_role('cashier')) {
    header("Location: ../index.php");
    exit();
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Fetch store details
$store_name = 'General Store';
$store_location = '';
$store_contact = '';

// Set default store if not set
if (!isset($_SESSION['store_id'])) {
    $stmt = $conn->prepare("SELECT id FROM stores LIMIT 1");
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $_SESSION['store_id'] = $row['id'];
    }
    $stmt->close();
}

if (isset($_SESSION['store_id'])) {
    $stmt = $conn->prepare("SELECT store_name, store_location, contact_info FROM stores WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['store_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $store_name = $row['store_name'];
        $store_location = $row['store_location'];
        $store_contact = $row['contact_info'];
    }
    $stmt->close();
}
$_SESSION['store_name'] = $store_name;

// Get or create default customer
function get_default_customer_id($conn) {
    $customer_name = 'Walk-in Customer';
    $stmt = $conn->prepare("SELECT id FROM customers WHERE name = ?");
    $stmt->bind_param("s", $customer_name);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc()['id'];
    }
    
    // Create default customer if not exists
    $stmt = $conn->prepare("INSERT INTO customers (name, phone) VALUES (?, '')");
    $stmt->bind_param("s", $customer_name);
    $stmt->execute();
    return $stmt->insert_id;
}

// Process sale transaction
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['process_sale'])) {
    $customer_id = isset($_POST['customer_id']) && $_POST['customer_id'] ? (int)$_POST['customer_id'] : get_default_customer_id($conn);
    $payment_method = $_POST['payment_method'];
    $amount_paid = (float)$_POST['amount_paid'];
    $cart = json_decode($_POST['cart_items'], true);
    $total = (float)$_POST['total'];
    $balance = $amount_paid - $total;
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Create sale record
        $sale_sql = "INSERT INTO sales (store_id, cashier_id, customer_id, total, amount_paid, balance, payment_method) 
                      VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sale_sql);
        $stmt->bind_param(
            "iiiddds", 
            $_SESSION['store_id'], 
            $_SESSION['user_id'], 
            $customer_id, 
            $total, 
            $amount_paid, 
            $balance, 
            $payment_method
        );
        $stmt->execute();
        $sale_id = $stmt->insert_id;
        $stmt->close();
        
        // Process each cart item
        foreach ($cart as $item) {
            $product_id = $item['id'];
            $quantity = $item['quantity'];
            
            // Update product stock
            $update_sql = "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?";
            $stmt = $conn->prepare($update_sql);
            $stmt->bind_param("ii", $quantity, $product_id);
            $stmt->execute();
            $stmt->close();
            
            // Save sale item
            $item_sql = "INSERT INTO sale_items (sale_id, product_id, product_name, quantity, price, unit) 
                          VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($item_sql);
            $stmt->bind_param(
                "iisids", 
                $sale_id, 
                $product_id, 
                $item['name'], 
                $quantity, 
                $item['price'], 
                $item['unit']
            );
            $stmt->execute();
            $stmt->close();
        }
        
        $conn->commit();
        $_SESSION['sale_id'] = $sale_id;
        $_SESSION['cart'] = [];
        
        // Return success response
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'sale_id' => $sale_id]);
        exit();
        
    } catch (Exception $e) {
        $conn->rollback();
        error_log("Sale processing error: " . $e->getMessage());
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Transaction failed: ' . $e->getMessage()]);
        exit();
    }
}

// Fetch products and customers
$products_result = $conn->query("SELECT id, product_name, price, cost_price, stock_quantity, barcode, pieces_per_carton FROM products ORDER BY product_name ASC");
$customers_result = $conn->query("SELECT id, name, phone FROM customers ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS - <?= htmlspecialchars($store_name) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* All CSS styles remain unchanged */
        :root {
            --primary: #3498db;
            --secondary: #2c3e50;
            --success: #2ecc71;
            --danger: #e74c3c;
            --light: #ecf0f1;
            --dark: #34495e;
            --gray: #95a5a6;
            --accent: #9b59b6;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1600px;
            margin: 0 auto;
        }
        
        header {
            background: linear-gradient(135deg, var(--secondary), var(--dark));
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo i {
            font-size: 2.8rem;
            color: var(--primary);
        }
        
        .logo-text h1 {
            font-size: 2.2rem;
        }
        
        .logo-text p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .user-info {
            text-align: right;
        }
        
        .user-info .time {
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .user-info .date {
            font-size: 1rem;
            opacity: 0.9;
        }
        
        .user-info p {
            margin-top: 5px;
        }
        
        .user-info .logout-btn {
            background: var(--danger);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .main-tabs {
            display: flex;
            border-bottom: 2px solid var(--secondary);
            margin-bottom: 20px;
        }
        
        .main-tab {
            padding: 15px 30px;
            cursor: pointer;
            font-size: 1.2rem;
            font-weight: 600;
            color: #fff;
            opacity: 0.7;
        }
        
        .main-tab.active {
            color: #fff;
            opacity: 1;
            border-bottom: 3px solid var(--primary);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .layout {
            display: grid;
            grid-template-columns: 1fr 450px;
            gap: 30px;
        }
        
        .products-section, .sales-history-section {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .products-header, .sales-history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 15px;
        }
        
        h2 {
            color: var(--secondary);
            font-size: 1.8rem;
        }
        
        .search-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 50%;
            border: 1px solid #ddd;
            border-radius: 25px;
            padding: 5px 15px;
            background: #fff;
        }
        
        .search-input {
            width: 100%;
            border: none;
            padding: 10px;
            font-size: 1.1rem;
            background: transparent;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
            max-height: 70vh;
            overflow-y: auto;
            padding: 5px;
        }
        
        .product-card {
            border: 1px solid #e0e7ff;
            border-radius: 15px;
            padding: 20px;
            transition: all 0.3s ease;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .product-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--primary);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }
        
        .product-card:hover:before {
            transform: scaleX(1);
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        .product-card.out-of-stock {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .product-name {
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--dark);
            margin-bottom: 8px;
        }
        
        .product-price {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary);
            margin-bottom: 8px;
        }
        
        .product-stock {
            font-size: 1rem;
            padding: 6px 15px;
            border-radius: 20px;
            display: inline-block;
            font-weight: 600;
        }
        
        .product-stock.in-stock {
            background: #e8f5e9;
            color: #2e7d32;
        }
        
        .product-stock.out-of-stock {
            background: #ffebee;
            color: #c62828;
        }
        
        .cart-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
            height: fit-content;
        }
        
        .cart-header {
            background: linear-gradient(135deg, var(--primary), #1a5276);
            color: white;
            padding: 25px;
            border-radius: 15px 15px 0 0;
        }
        
        .cart-body {
            padding: 20px;
            max-height: 400px;
            overflow-y: auto;
        }
        
        .empty-cart {
            text-align: center;
            padding: 50px 20px;
            color: var(--gray);
        }
        
        .cart-item {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            gap: 15px;
            align-items: center;
        }
        
        .cart-item-details {
            flex-grow: 1;
        }
        
        .cart-item-name {
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .cart-item-sub {
            font-size: 0.9rem;
            color: var(--gray);
        }
        
        .cart-item-total {
            font-weight: 700;
            font-size: 1.1rem;
        }
        
        .cart-item-remove {
            background: none;
            border: none;
            color: var(--danger);
            cursor: pointer;
            font-size: 1.2rem;
            padding: 5px;
            transition: all 0.2s;
        }
        
        .cart-item-remove:hover {
            transform: scale(1.2);
        }
        
        .cart-footer {
            padding: 25px;
            background: #f8f9fa;
            border-radius: 0 0 15px 15px;
        }
        
        .cart-total-section {
            display: flex;
            justify-content: space-between;
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 20px;
            color: var(--dark);
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        
        .btn {
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-success {
            background: var(--success);
            color: white;
            flex-grow: 1;
        }
        
        .btn-success:hover {
            background: #27ae60;
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: var(--danger);
            color: white;
        }
        
        .btn-danger:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: var(--gray);
            color: white;
        }
        
        .btn-secondary:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
        }
        
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 550px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            position: relative;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 2rem;
            cursor: pointer;
            color: var(--gray);
            transition: color 0.2s;
        }
        
        .modal-close:hover {
            color: var(--danger);
        }
        
        .modal-body .quantity-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .modal-footer {
            border-top: 1px solid #eee;
            padding-top: 20px;
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        .carton-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid var(--accent);
        }
        
        .carton-section h3 {
            margin-bottom: 15px;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .carton-section h3 i {
            font-size: 1.2rem;
        }
        
        @media print {
            body * {
                visibility: hidden;
            }
            #printable-receipt, 
            #printable-receipt * {
                visibility: visible;
            }
            #printable-receipt {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                padding: 10px;
                background: white;
                font-size: 12pt;
            }
        }
        
        #printable-receipt { 
            display: none; 
            font-family: 'Courier New', Courier, monospace;
            width: 77.5mm;
            font-size: 12pt;
            font-weight: bold;
            padding: 10px;
        }
        
        /* New styles */
        .payment-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            border-left: 4px solid #3498db;
        }
        
        .payment-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        
        .payment-label {
            font-weight: 600;
        }
        
        .payment-input {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 1rem;
            margin-bottom: 10px;
        }
        
        .amount-due {
            font-size: 1.5rem;
            font-weight: 700;
            color: #e74c3c;
        }
        
        .balance {
            font-size: 1.3rem;
            font-weight: 700;
            color: #27ae60;
        }
        
        .sales-history-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .sales-history-table th, 
        .sales-history-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .sales-history-table th {
            background-color: #2c3e50;
            color: white;
        }
        
        .sales-history-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .view-receipt-btn {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .view-receipt-btn:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
        }
        
        .history-search {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }
        
        .history-search input {
            flex: 1;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        
        .date-filter {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            align-items: center;
        }
        
        .sale-status {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .status-completed {
            background-color: #e8f5e9;
            color: #2e7d32;
        }
        
        .status-pending {
            background-color: #fff8e1;
            color: #ff8f00;
        }
        
        .history-actions {
            display: flex;
            gap: 5px;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            gap: 5px;
        }
        
        .page-btn {
            padding: 8px 15px;
            border: 1px solid #ddd;
            background: white;
            cursor: pointer;
            border-radius: 5px;
        }
        
        .page-btn.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        @media (max-width: 992px) {
            .layout {
                grid-template-columns: 1fr;
            }
            
            .search-bar {
                width: 100%;
            }
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            .user-info {
                text-align: center;
                margin-top: 15px;
                width: 100%;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            }
            
            .date-filter {
                flex-direction: column;
                align-items: stretch;
            }
            
            .sales-history-table {
                font-size: 0.9rem;
            }
            
            .sales-history-table th, 
            .sales-history-table td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-cash-register"></i>
                    <div class="logo-text">
                        <h1><?= htmlspecialchars($store_name) ?></h1>
                        <p>POS System</p>
                    </div>
                </div>
                <div class="user-info">
                    <div id="live-time" class="time">00:00:00</div>
                    <div id="live-date" class="date">January 1, 2023</div>
                    <p><i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['full_name']) ?></p>
                    <a href="../logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        </header>

        <div class="main-tabs">
            <div class="main-tab active" data-tab="pos-tab"><i class="fas fa-th-large"></i> POS</div>
            <div class="main-tab" data-tab="history-tab"><i class="fas fa-history"></i> Sales History</div>
        </div>

        <div id="pos-tab" class="tab-content active">
            <div class="layout">
                <div class="products-section">
                    <div class="products-header">
                        <h2><i class="fas fa-boxes"></i> Products</h2>
                        <div class="search-bar">
                            <i class="fas fa-search"></i>
                            <input type="text" id="product-search" class="search-input" placeholder="Search products...">
                        </div>
                    </div>
                    <div class="products-grid" id="products-grid">
                        <?php if ($products_result && $products_result->num_rows > 0): ?>
                            <?php while ($product = $products_result->fetch_assoc()): ?>
                                <div class="product-card <?= $product['stock_quantity'] <= 0 ? 'out-of-stock' : '' ?>" 
                                     data-product-id="<?= $product['id'] ?>" 
                                     data-product-name="<?= htmlspecialchars($product['product_name']) ?>" 
                                     data-product-price="<?= $product['price'] ?>" 
                                     data-cost-price="<?= $product['cost_price'] ?>" 
                                     data-stock-quantity="<?= $product['stock_quantity'] ?>" 
                                     data-pieces-per-carton="<?= $product['pieces_per_carton'] ?? 1 ?>">
                                    <div class="product-name"><?= htmlspecialchars($product['product_name']) ?></div>
                                    <div class="product-price">₦<?= number_format($product['price'], 2) ?></div>
                                    <div class="product-stock <?= $product['stock_quantity'] > 0 ? 'in-stock' : 'out-of-stock' ?>">
                                        <?= $product['stock_quantity'] > 0 ? $product['stock_quantity'] . ' in stock' : 'Out of Stock' ?>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="empty-cart"><i class="fas fa-box-open"></i><h3>No products found</h3></div>
                        <?php endif; ?>
                    </div>
                    <div style="text-align: center; margin-top: 20px;">
                        <button id="toggle-out-of-stock-btn" class="btn btn-primary">
                            <i class="fas fa-eye"></i> Show out-of-stock Products
                        </button>
                    </div>
                </div>
                <div class="cart-container">
                    <div class="cart-header">
                        <h2><i class="fas fa-shopping-cart"></i> Current Sale</h2>
                    </div>
                    <div class="cart-body" id="cart-items">
                        <div class="empty-cart">
                            <i class="fas fa-shopping-cart"></i>
                            <h3>Your cart is empty</h3>
                            <p>Add products to start a sale</p>
                        </div>
                    </div>
                    <div class="cart-footer">
                        <div class="cart-total-section">
                            <span>Total:</span>
                            <span id="cart-total">₦0.00</span>
                        </div>
                        
                        <div class="payment-section">
                            <div class="payment-row">
                                <span class="payment-label">Amount Due:</span>
                                <span id="amount-due" class="amount-due">₦0.00</span>
                            </div>
                            
                            <div class="form-group">
                                <label for="amount_paid">Amount Paid:</label>
                                <input type="number" id="amount_paid" name="amount_paid" class="payment-input" min="0" step="0.01" value="0.00">
                            </div>
                            
                            <div class="payment-row">
                                <span class="payment-label">Balance:</span>
                                <span id="balance" class="balance">₦0.00</span>
                            </div>
                        </div>
                        
                        <form id="sale-form">
                            <div class="form-group">
                                <label for="customer_id">Customer</label>
                                <input list="customers-list" id="customer_input" class="form-control" placeholder="Search customer...">
                                <datalist id="customers-list">
                                    <?php 
                                    $customers_result->data_seek(0);
                                    while($customer = $customers_result->fetch_assoc()): ?>
                                        <option value="<?= htmlspecialchars($customer['name']) ?>" data-id="<?= $customer['id'] ?>"></option>
                                    <?php endwhile; ?>
                                </datalist>
                                <input type="hidden" name="customer_id" id="customer_id">
                            </div>
                            <div class="form-group">
                                <label for="payment_method">Payment Method</label>
                                <select name="payment_method" id="payment_method" class="form-control">
                                    <option value="cash">Cash</option>
                                    <option value="credit_card">Credit Card</option>
                                    <option value="transfer">Bank Transfer</option>
                                </select>
                            </div>
                            <div class="btn-group">
                                <button type="button" id="clear-cart-btn" class="btn btn-danger">
                                    <i class="fas fa-trash"></i> Clear
                                </button>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check-circle"></i> Process Sale
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="history-tab" class="tab-content">
            <div class="sales-history-section">
                <div class="sales-history-header">
                    <h2><i class="fas fa-receipt"></i> Sales Report</h2>
                    <div class="history-search">
                        <input type="text" id="history-search" placeholder="Search transactions...">
                        <button id="filter-sales" class="btn btn-primary">Search</button>
                    </div>
                </div>
                <div class="date-filter">
                    <label for="start-date">From:</label>
                    <input type="date" id="start-date" class="form-control">
                    <label for="end-date">To:</label>
                    <input type="date" id="end-date" class="form-control">
                    <button id="apply-date-filter" class="btn btn-primary">Apply</button>
                </div>
                <div id="sales-history-container">
                    <table class="sales-history-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="sales-history-body">
                            <tr>
                                <td colspan="7" style="text-align: center;">Select a date range to view sales</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="pagination" id="pagination">
                        <!-- Pagination will be generated here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="pos-modal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modal-product-name">Product Name</h2>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <p>Cost Price: <strong id="modal-cost-price">₦0.00</strong></p>
                <p>Available Stock: <strong id="modal-stock-quantity">0</strong></p>
                
                <div class="carton-section">
                    <h3><i class="fas fa-box"></i> Carton Pricing</h3>
                    <div class="quantity-grid">
                        <div class="form-group">
                            <label for="modal-carton-quantity">Quantity (ctn)</label>
                            <input type="number" id="modal-carton-quantity" class="form-control" value="0" min="0">
                        </div>
                        <div class="form-group">
                            <label for="modal-carton-price">Price (per ctn)</label>
                            <input type="number" id="modal-carton-price" class="form-control" step="0.01" min="0" value="0.00">
                        </div>
                    </div>
                </div>
                
                <div class="carton-section">
                    <h3><i class="fas fa-cube"></i> Piece Pricing</h3>
                    <div class="quantity-grid">
                        <div class="form-group">
                            <label for="modal-piece-quantity">Quantity (pcs)</label>
                            <input type="number" id="modal-piece-quantity" class="form-control" value="1" min="0">
                        </div>
                        <div class="form-group">
                            <label for="modal-piece-price">Price (per pc)</label>
                            <input type="number" id="modal-piece-price" class="form-control" step="0.01" min="0" value="0.00">
                        </div>
                    </div>
                </div>
                
                <div class="carton-section">
                    <h3><i class="fas fa-bolt"></i> Recommended Pricing</h3>
                    <div class="quantity-grid">
                        <div class="form-group">
                            <label for="auto-carton-price">Carton Price</label>
                            <input type="number" id="auto-carton-price" class="form-control" readonly value="0.00">
                        </div>
                        <div class="form-group">
                            <label for="auto-piece-price">Piece Price</label>
                            <input type="number" id="auto-piece-price" class="form-control" readonly value="0.00">
                        </div>
                    </div>
                    <div class="form-group">
                        <input type="checkbox" id="use-recommended-pricing" checked>
                        <label for="use-recommended-pricing">Use recommended pricing</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary modal-close">Cancel</button>
                <button id="add-to-cart-btn" class="btn btn-primary">Add to Cart</button>
            </div>
        </div>
    </div>
    
    <div id="receipt-modal" class="modal-overlay">
        <div class="modal-content" id="receipt-modal-content">
            <div class="modal-header"><h2>Receipt</h2><button class="modal-close">&times;</button></div>
            <div class="modal-body" id="receipt-body"></div>
            <div class="modal-footer">
                <button class="btn btn-secondary modal-close">New Sale</button>
                <button id="print-receipt-btn" class="btn btn-primary"><i class="fas fa-print"></i> Print</button>
            </div>
        </div>
    </div>
    
    <div id="printable-receipt"></div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // DOM elements
        const productGrid = document.getElementById('products-grid');
        const productSearchInput = document.getElementById('product-search');
        const cartItemsContainer = document.getElementById('cart-items');
        const cartTotalEl = document.getElementById('cart-total');
        const amountDueEl = document.getElementById('amount-due');
        const amountPaidInput = document.getElementById('amount_paid');
        const balanceEl = document.getElementById('balance');
        const clearCartBtn = document.getElementById('clear-cart-btn');
        const saleForm = document.getElementById('sale-form');
        const customerInput = document.getElementById('customer_input');
        const customerIdInput = document.getElementById('customer_id');
        const posModal = document.getElementById('pos-modal');
        const addToCartBtn = document.getElementById('add-to-cart-btn');
        const receiptModal = document.getElementById('receipt-modal');
        const printReceiptBtn = document.getElementById('print-receipt-btn');
        const toggleOutOfStockBtn = document.getElementById('toggle-out-of-stock-btn');
        const useRecommendedPricing = document.getElementById('use-recommended-pricing');
        const salesHistoryBody = document.getElementById('sales-history-body');
        const historySearch = document.getElementById('history-search');
        const startDate = document.getElementById('start-date');
        const endDate = document.getElementById('end-date');
        const applyDateFilter = document.getElementById('apply-date-filter');
        const paginationContainer = document.getElementById('pagination');
        const filterSalesBtn = document.getElementById('filter-sales');
        
        let currentProduct = null;
        let showingOutOfStock = false;
        let cart = [];
        let salesHistory = [];
        let currentPage = 1;
        const itemsPerPage = 10;

        // Initialize the POS
        function initPOS() {
            updateClock();
            setInterval(updateCartTotal, 1000);
            setInterval(updateClock, 1000);
            setupEventListeners();
            updateCartDisplay();
            
            // Set default date range to current month
            const today = new Date();
            const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
            startDate.value = formatDate(firstDay);
            endDate.value = formatDate(today);
        }
        
        // Format date as YYYY-MM-DD
        function formatDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }
        
        // Setup all event listeners
        function setupEventListeners() {
            // Product grid click event
            productGrid.addEventListener('click', function(e) {
                const card = e.target.closest('.product-card');
                if (card) {
                    openPosModal(card);
                }
            });
            
            // Product search
            productSearchInput.addEventListener('input', function() {
                const filter = this.value.toLowerCase();
                document.querySelectorAll('.product-card').forEach(card => {
                    const name = card.dataset.productName.toLowerCase();
                    card.style.display = name.includes(filter) ? "block" : "none";
                });
            });
            
            // Tab switching
            document.querySelectorAll('.main-tab').forEach(tab => {
                tab.addEventListener('click', function() {
                    // Remove active class from all tabs
                    document.querySelectorAll('.main-tab').forEach(t => t.classList.remove('active'));
                    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                    
                    // Add active to clicked tab
                    this.classList.add('active');
                    const tabId = this.dataset.tab;
                    document.getElementById(tabId).classList.add('active');
                    
                    // Load history if needed
                    if (tabId === 'history-tab') {
                        loadSalesHistory();
                    }
                });
            });
            
            // Modal close buttons
            document.querySelectorAll('.modal-close').forEach(btn => {
                btn.addEventListener('click', function() {
                    posModal.style.display = 'none';
                    receiptModal.style.display = 'none';
                });
            });
            
            // Overlay click to close modals
            document.querySelectorAll('.modal-overlay').forEach(overlay => {
                overlay.addEventListener('click', function(e) {
                    if (e.target === this) {
                        this.style.display = 'none';
                    }
                });
            });
            
            // Add to cart button
            addToCartBtn.addEventListener('click', addToCart);
            
            // Clear cart button
            clearCartBtn.addEventListener('click', clearCart);
            
            // Process sale form
            saleForm.addEventListener('submit', function(e) {
                e.preventDefault();
                processSale();
            });
            
            // Remove item from cart
            cartItemsContainer.addEventListener('click', function(e) {
                if (e.target.classList.contains('cart-item-remove')) {
                    removeFromCart(e.target.dataset.id);
                }
            });
            
            // Print receipt button
            printReceiptBtn.addEventListener('click', function() {
                const printableReceipt = document.getElementById('printable-receipt');
                printableReceipt.style.display = 'block';
                window.print();
                setTimeout(() => {
                    printableReceipt.style.display = 'none';
                }, 500);
            });
            
            // Toggle out-of-stock products
            toggleOutOfStockBtn.addEventListener('click', function() {
                showingOutOfStock = !showingOutOfStock;
                document.querySelectorAll('.product-card.out-of-stock').forEach(card => {
                    card.style.display = showingOutOfStock ? 'block' : 'none';
                });
                this.innerHTML = showingOutOfStock ? 
                    '<i class="fas fa-eye-slash"></i> Hide out-of-stock Products' : 
                    '<i class="fas fa-eye"></i> Show out-of-stock Products';
            });
            
            // Use recommended pricing toggle
            useRecommendedPricing.addEventListener('change', function() {
                if (this.checked && currentProduct) {
                    const cartonPrice = currentProduct.price * currentProduct.piecesPerCarton;
                    document.getElementById('modal-carton-price').value = cartonPrice.toFixed(2);
                    document.getElementById('modal-piece-price').value = currentProduct.price.toFixed(2);
                }
            });
            
            // Customer selection
            customerInput.addEventListener('input', function() {
                const options = document.querySelectorAll('#customers-list option');
                let found = false;
                options.forEach(option => {
                    if (option.value === this.value) {
                        customerIdInput.value = option.dataset.id;
                        found = true;
                    }
                });
                if (!found) customerIdInput.value = '';
            });
            
            // Carton quantity changes
            document.getElementById('modal-carton-quantity').addEventListener('input', function() {
                if (this.value > 0) {
                    document.getElementById('modal-piece-quantity').value = 0;
                }
            });
            
            // Piece quantity changes
            document.getElementById('modal-piece-quantity').addEventListener('input', function() {
                if (this.value > 0) {
                    document.getElementById('modal-carton-quantity').value = 0;
                }
            });
            
            // Amount paid input
            amountPaidInput.addEventListener('input', function() {
                const total = cart.reduce((sum, item) => sum + (item.quantity * item.price), 0);
                const amountPaid = parseFloat(this.value) || 0;
                const balance = amountPaid - total;
                
                balanceEl.textContent = `₦${balance.toFixed(2)}`;
                if (balance < 0) {
                    balanceEl.style.color = '#e74c3c';
                } else {
                    balanceEl.style.color = '#27ae60';
                }
            });
            
            // Sales history search
            filterSalesBtn.addEventListener('click', function() {
                filterSalesHistory();
            });
            
            // Apply date filter
            applyDateFilter.addEventListener('click', function() {
                loadSalesHistory();
            });
        }
        
        // Update cart display
        function updateCartDisplay() {
            cartItemsContainer.innerHTML = '';
            
            if (cart.length === 0) {
                cartItemsContainer.innerHTML = `
                    <div class="empty-cart">
                        <i class="fas fa-shopping-cart"></i>
                        <h3>Your cart is empty</h3>
                        <p>Add products to start a sale</p>
                    </div>
                `;
            } else {
                cart.forEach((item, index) => {
                    const itemEl = document.createElement('div');
                    itemEl.classList.add('cart-item');
                    itemEl.innerHTML = `
                        <div class="cart-item-details">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-sub">${item.quantity} ${item.unit} x ₦${item.price.toFixed(2)}</div>
                        </div>
                        <div class="cart-item-total">₦${(item.quantity * item.price).toFixed(2)}</div>
                        <button class="cart-item-remove" data-id="${index}">&times;</button>
                    `;
                    cartItemsContainer.appendChild(itemEl);
                });
            }
            
            updateCartTotal();
        }
        
        // Update cart total
        function updateCartTotal() {
            const total = cart.reduce((sum, item) => sum + (item.quantity * item.price), 0);
            cartTotalEl.textContent = `₦${total.toFixed(2)}`;
            amountDueEl.textContent = `₦${total.toFixed(2)}`;
            
            // Update balance
            const amountPaid = parseFloat(amountPaidInput.value) || 0;
            const balance = amountPaid - total;
            balanceEl.textContent = `₦${balance.toFixed(2)}`;
            if (balance < 0) {
                balanceEl.style.color = '#e74c3c';
            } else {
                balanceEl.style.color = '#27ae60';
            }
        }
        
        // Open product modal
        function openPosModal(productCard) {
            currentProduct = { 
                id: productCard.dataset.productId, 
                name: productCard.dataset.productName, 
                price: parseFloat(productCard.dataset.productPrice), 
                costPrice: parseFloat(productCard.dataset.costPrice), 
                piecesPerCarton: parseInt(productCard.dataset.piecesPerCarton, 10) || 1,
                stockQuantity: parseInt(productCard.dataset.stockQuantity, 10)
            };
            
            document.getElementById('modal-product-name').textContent = currentProduct.name;
            document.getElementById('modal-cost-price').textContent = `₦${currentProduct.costPrice.toFixed(2)}`;
            document.getElementById('modal-stock-quantity').textContent = currentProduct.stockQuantity;
            
            // Calculate recommended pricing
            const cartonPrice = currentProduct.price * currentProduct.piecesPerCarton;
            
            document.getElementById('auto-piece-price').value = currentProduct.price.toFixed(2);
            document.getElementById('auto-carton-price').value = cartonPrice.toFixed(2);
            
            // Set modal inputs
            document.getElementById('modal-piece-price').value = currentProduct.price.toFixed(2);
            document.getElementById('modal-carton-price').value = cartonPrice.toFixed(2);
            document.getElementById('modal-carton-quantity').value = 0;
            document.getElementById('modal-piece-quantity').value = 0;
            
            // Show modal
            posModal.style.display = 'flex';
        }
        
        // Add to cart function
        function addToCart() {
            const cartonQty = parseInt(document.getElementById('modal-carton-quantity').value) || 0;
            const pieceQty = parseInt(document.getElementById('modal-piece-quantity').value) || 0;
            const cartonPrice = parseFloat(document.getElementById('modal-carton-price').value);
            const piecePrice = parseFloat(document.getElementById('modal-piece-price').value);
            
            if (cartonQty <= 0 && pieceQty <= 0) {
                alert('Please enter a quantity for either cartons or pieces.');
                return;
            }
            
            if (cartonQty > 0) {
                cart.push({
                    id: currentProduct.id,
                    name: `${currentProduct.name} (Carton)`,
                    quantity: cartonQty,
                    price: cartonPrice,
                    unit: 'ctn'
                });
            }
            
            if (pieceQty > 0) {
                cart.push({
                    id: currentProduct.id,
                    name: `${currentProduct.name} (Piece)`,
                    quantity: pieceQty,
                    price: piecePrice,
                    unit: 'pcs'
                });
            }
            
            // Close modal
            posModal.style.display = 'none';
            
            // Update cart display
            updateCartDisplay();
            
            // Show success message
            alert('Product added to cart successfully!');
        }
        
        // Clear cart function
        function clearCart() {
            if (confirm('Are you sure you want to clear the cart?')) {
                cart = [];
                updateCartDisplay();
                alert('Cart cleared successfully!');
            }
        }
        
        // Remove from cart function
        function removeFromCart(index) {
            if (confirm('Remove this item from cart?')) {
                cart.splice(index, 1);
                updateCartDisplay();
            }
        }
        
        // Process sale function
        function processSale() {
            if (cart.length === 0) {
                alert('Your cart is empty. Add products before processing a sale.');
                return;
            }
            
            const total = cart.reduce((sum, item) => sum + (item.quantity * item.price), 0);
            const amountPaid = parseFloat(amountPaidInput.value) || 0;
            
            if (amountPaid < total) {
                if (!confirm(`Customer has paid ₦${amountPaid.toFixed(2)} but total is ₦${total.toFixed(2)}. Do you want to proceed with partial payment?`)) {
                    return;
                }
            }
            
            // Prepare data for AJAX request
            const formData = new FormData();
            formData.append('process_sale', 'true');
            formData.append('customer_id', customerIdInput.value || 0);
            formData.append('payment_method', document.getElementById('payment_method').value);
            formData.append('amount_paid', amountPaid);
            formData.append('total', total);
            formData.append('cart_items', JSON.stringify(cart));
            
            // Show loading indicator
            const processBtn = saleForm.querySelector('button[type="submit"]');
            processBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            processBtn.disabled = true;
            
            // Send AJAX request
            fetch('pos.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Show receipt
                    fetchReceipt(data.sale_id);
                } else {
                    alert('Error: ' + (data.message || 'Transaction failed'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while processing the sale');
            })
            .finally(() => {
                processBtn.innerHTML = '<i class="fas fa-check-circle"></i> Process Sale';
                processBtn.disabled = false;
            });
        }
        
        // Fetch receipt data
        function fetchReceipt(saleId) {
            fetch(`get_receipt.php?sale_id=${saleId}`)
                .then(response => response.json())
                .then(data => {
                    showReceipt(data);
                })
                .catch(error => {
                    console.error('Error fetching receipt:', error);
                    alert('Failed to load receipt data');
                });
        }
        
        // Show receipt function
        function showReceipt(receiptData) {
            // Populate on-screen modal
            let itemsHtml = `
                <div style="text-align: center; margin-bottom: 15px;">
                    <h2 style="color: #3498db;">${receiptData.store_name}</h2>
                    <p>${receiptData.store_location || ''}</p>
                    <p>${receiptData.store_contact || ''}</p>
                </div>
                
                <div style="margin-bottom: 15px; border-bottom: 1px dashed #ccc; padding-bottom: 10px;">
                    <p><strong>Receipt ID:</strong> ${receiptData.id}</p>
                    <p><strong>Date:</strong> ${new Date(receiptData.sale_date).toLocaleString()}</p>
                    <p><strong>Cashier:</strong> ${receiptData.cashier}</p>
                    <p><strong>Customer:</strong> ${receiptData.customer_name || 'Walk-in Customer'}</p>
                </div>
                
                <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
                    <thead>
                        <tr style="background: #f0f0f0;">
                            <th style="padding: 8px; text-align: left; border-bottom: 1px solid #ddd;">SN</th>
                            <th style="padding: 8px; text-align: left; border-bottom: 1px solid #ddd;">Item</th>
                            <th style="padding: 8px; text-align: center; border-bottom: 1px solid #ddd;">Qty</th>
                            <th style="padding: 8px; text-align: right; border-bottom: 1px solid #ddd;">Rate</th>
                            <th style="padding: 8px; text-align: right; border-bottom: 1px solid #ddd;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            
            receiptData.items.forEach((item, index) => {
                itemsHtml += `
                    <tr>
                        <td style="padding: 8px; border-bottom: 1px solid #eee;">${index + 1}</td>
                        <td style="padding: 8px; border-bottom: 1px solid #eee;">${item.product_name}</td>
                        <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: center;">${item.quantity} ${item.unit}</td>
                        <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: right;">₦${parseFloat(item.price).toFixed(2)}</td>
                        <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: right;">₦${(item.quantity * item.price).toFixed(2)}</td>
                    </tr>
                `;
            });
            
            itemsHtml += `
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" style="padding: 8px; text-align: right; font-weight: bold; border-top: 2px solid #ddd;">Total:</td>
                            <td style="padding: 8px; text-align: right; font-weight: bold; border-top: 2px solid #ddd;">₦${parseFloat(receiptData.total).toFixed(2)}</td>
                        </tr>
                        <tr>
                            <td colspan="4" style="padding: 8px; text-align: right; font-weight: bold;">Amount Paid:</td>
                            <td style="padding: 8px; text-align: right; font-weight: bold;">₦${parseFloat(receiptData.amount_paid).toFixed(2)}</td>
                        </tr>
                        <tr>
                            <td colspan="4" style="padding: 8px; text-align: right; font-weight: bold;">Balance:</td>
                            <td style="padding: 8px; text-align: right; font-weight: bold; color: ${receiptData.balance < 0 ? '#e74c3c' : '#27ae60'}">
                                ₦${Math.abs(receiptData.balance).toFixed(2)} ${receiptData.balance < 0 ? '(Change Due)' : '(Owed)'}
                            </td>
                        </tr>
                    </tfoot>
                </table>
                
                <div style="margin-top: 15px; padding: 10px; background: #f8f9fa; border-radius: 5px;">
                    <p><strong>Amount in Words:</strong> ${receiptData.amount_in_words}</p>
                </div>
                
                <div style="margin-top: 20px; text-align: center; color: #7f8c8d; font-size: 0.9rem;">
                    <p>Thank you for your patronage!</p>
                    <p>${receiptData.store_name}</p>
                </div>
            `;
            
            document.getElementById('receipt-body').innerHTML = itemsHtml;
            receiptModal.style.display = 'flex';
            
            // Prepare printable receipt
            const printableReceipt = document.getElementById('printable-receipt');
            printableReceipt.innerHTML = `
                <div style="width: 100%; text-align: center; font-family: Arial, sans-serif; padding: 10px;">
                    <h2 style="font-size: 18px; margin-bottom: 5px;">${receiptData.store_name}</h2>
                    <p style="font-size: 12px; margin: 2px 0;">${receiptData.store_location || ''}</p>
                    <p style="font-size: 12px; margin: 2px 0;">${receiptData.store_contact || ''}</p>
                    
                    <div style="margin: 10px 0; border-top: 1px dashed #000; padding-top: 5px;">
                        <p style="font-size: 10px; margin: 2px 0;"><strong>RECEIPT #:</strong> ${receiptData.id}</p>
                        <p style="font-size: 10px; margin: 2px 0;"><strong>DATE:</strong> ${new Date(receiptData.sale_date).toLocaleString()}</p>
                        <p style="font-size: 10px; margin: 2px 0;"><strong>CASHIER:</strong> ${receiptData.cashier}</p>
                        <p style="font-size: 10px; margin: 2px 0;"><strong>CUSTOMER:</strong> ${receiptData.customer_name || 'Walk-in'}</p>
                    </div>
                    
                    <table style="width: 100%; border-collapse: collapse; font-size: 10px; margin-bottom: 10px;">
                        <thead>
                            <tr>
                                <th style="text-align: left; padding: 3px 0; border-bottom: 1px dashed #000;">SN</th>
                                <th style="text-align: left; padding: 3px 0; border-bottom: 1px dashed #000;">ITEM</th>
                                <th style="text-align: center; padding: 3px 0; border-bottom: 1px dashed #000;">QTY</th>
                                <th style="text-align: right; padding: 3px 0; border-bottom: 1px dashed #000;">RATE</th>
                                <th style="text-align: right; padding: 3px 0; border-bottom: 1px dashed #000;">AMOUNT</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${receiptData.items.map((item, index) => `
                                <tr>
                                    <td style="padding: 3px 0;">${index + 1}</td>
                                    <td style="padding: 3px 0;">${item.product_name}</td>
                                    <td style="text-align: center; padding: 3px 0;">${item.quantity} ${item.unit}</td>
                                    <td style="text-align: right; padding: 3px 0;">₦${parseFloat(item.price).toFixed(2)}</td>
                                    <td style="text-align: right; padding: 3px 0;">₦${(item.quantity * item.price).toFixed(2)}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" style="text-align: right; padding: 3px 0; border-top: 1px dashed #000;"><strong>Total:</strong></td>
                                <td style="text-align: right; padding: 3px 0; border-top: 1px dashed #000;"><strong>₦${parseFloat(receiptData.total).toFixed(2)}</strong></td>
                            </tr>
                            <tr>
                                <td colspan="4" style="text-align: right; padding: 3px 0;"><strong>Amount Paid:</strong></td>
                                <td style="text-align: right; padding: 3px 0;"><strong>₦${parseFloat(receiptData.amount_paid).toFixed(2)}</strong></td>
                            </tr>
                            <tr>
                                <td colspan="4" style="text-align: right; padding: 3px 0;"><strong>Balance:</strong></td>
                                <td style="text-align: right; padding: 3px 0; color: ${receiptData.balance < 0 ? '#e74c3c' : '#27ae60'}">
                                    <strong>₦${Math.abs(receiptData.balance).toFixed(2)} ${receiptData.balance < 0 ? '(Change)' : '(Owed)'}</strong>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                    
                    <div style="margin: 10px 0; font-size: 9px; text-align: center;">
                        <p><strong>Amount in Words:</strong> ${receiptData.amount_in_words}</p>
                    </div>
                    
                    <div style="margin-top: 15px; text-align: center; font-size: 9px;">
                        <p>Thank you for your business!</p>
                        <p>${receiptData.store_name}</p>
                    </div>
                </div>
            `;
            
            // Clear cart after successful sale
            cart = [];
            updateCartDisplay();
        }
        
        // Load sales history
        function loadSalesHistory() {
            salesHistoryBody.innerHTML = '<tr><td colspan="7" style="text-align: center;">Loading sales history...</td></tr>';
            
            const params = new URLSearchParams({
                start_date: startDate.value,
                end_date: endDate.value,
                page: currentPage
            });
            
            fetch(`get_sales.php?${params}`)
                .then(response => response.json())
                .then(data => {
                    if (data && Array.isArray(data)) {
                        salesHistory = data;
                        renderSalesHistory();
                        renderPagination();
                    } else {
                        throw new Error('Invalid data format');
                    }
                })
                .catch(error => {
                    console.error('Error loading sales history:', error);
                    salesHistoryBody.innerHTML = '<tr><td colspan="7" style="text-align: center; color: #e74c3c;">Failed to load sales history: ' + error.message + '</td></tr>';
                });
        }
        
        // Render sales history
        function renderSalesHistory() {
            if (!salesHistory.length) {
                salesHistoryBody.innerHTML = '<tr><td colspan="7" style="text-align: center;">No sales found</td></tr>';
                return;
            }
            
            salesHistoryBody.innerHTML = salesHistory.map(sale => `
                <tr>
                    <td>${sale.id}</td>
                    <td>${new Date(sale.sale_date).toLocaleDateString()}</td>
                    <td>${sale.customer_name || 'Walk-in'}</td>
                    <td>₦${parseFloat(sale.total).toFixed(2)}</td>
                    <td>${sale.payment_method}</td>
                    <td><span class="sale-status status-completed">Completed</span></td>
                    <td class="history-actions">
                        <button class="view-receipt-btn" data-id="${sale.id}">
                            <i class="fas fa-receipt"></i> View Receipt
                        </button>
                    </td>
                </tr>
            `).join('');
            
            // Add event listeners to view receipt buttons
            document.querySelectorAll('.view-receipt-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const saleId = this.dataset.id;
                    fetchReceipt(saleId);
                });
            });
        }
        
        // Render pagination
        function renderPagination() {
            // Simplified pagination for demo
            // In a real implementation, you'd get total pages from the server
            const totalPages = 5;
            let paginationHtml = '';
            
            for (let i = 1; i <= totalPages; i++) {
                paginationHtml += `
                    <button class="page-btn ${i === currentPage ? 'active' : ''}" data-page="${i}">
                        ${i}
                    </button>
                `;
            }
            
            paginationContainer.innerHTML = paginationHtml;
            
            // Add event listeners to pagination buttons
            document.querySelectorAll('.page-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    currentPage = parseInt(this.dataset.page);
                    loadSalesHistory();
                });
            });
        }
        
        // Filter sales history
        function filterSalesHistory() {
            const searchTerm = historySearch.value.toLowerCase();
            const filteredSales = salesHistory.filter(sale => {
                return (
                    sale.id.toString().includes(searchTerm) ||
                    (sale.customer_name && sale.customer_name.toLowerCase().includes(searchTerm)) ||
                    (sale.payment_method && sale.payment_method.toLowerCase().includes(searchTerm))
                );
            });
            
            salesHistory = filteredSales;
            currentPage = 1;
            renderSalesHistory();
            renderPagination();
        }
        
        // Update clock function
        function updateClock() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString();
            const dateStr = now.toLocaleDateString('en-US', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            
            document.getElementById('live-time').textContent = timeStr;
            document.getElementById('live-date').textContent = dateStr;
        }
        
        // Initialize the POS system
        initPOS();
    });
    </script>
</body>
</html>