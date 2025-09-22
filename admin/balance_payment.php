<?php
// admin/balance_payment.php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

if (!is_logged_in() || !has_role('cashier')) {
    header("Location: ../index.php");
    exit();
}

$errors = [];
$success = '';
$sale = null;
$customer = null;

if (!isset($_GET['sale_id']) || !isset($_GET['customer_id'])) {
    header("Location: customers.php");
    exit();
}

$sale_id = (int)$_GET['sale_id'];
$customer_id = (int)$_GET['customer_id'];

// Fetch sale details
$sale_stmt = $conn->prepare("
    SELECT s.*, st.store_name, u.full_name AS cashier_name
    FROM sales s
    LEFT JOIN stores st ON s.store_id = st.id
    LEFT JOIN users u ON s.cashier_id = u.id
    WHERE s.id = ? AND s.status = 'to balance'
");
$sale_stmt->bind_param("i", $sale_id);
$sale_stmt->execute();
$sale_result = $sale_stmt->get_result();

if ($sale_result->num_rows === 0) {
    $errors[] = "Sale not found or already fully paid";
} else {
    $sale = $sale_result->fetch_assoc();
}
$sale_stmt->close();

// Fetch customer details
$customer_stmt = $conn->prepare("SELECT * FROM customers WHERE id = ?");
$customer_stmt->bind_param("i", $customer_id);
$customer_stmt->execute();
$customer_result = $customer_stmt->get_result();
$customer = $customer_result->fetch_assoc();
$customer_stmt->close();

// Process payment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = (float)$_POST['amount'];
    $payment_method = trim($_POST['payment_method']);
    
    // Validate input
    if ($amount <= 0 || $amount > $sale['balance']) {
        $errors[] = "Invalid payment amount. Must be between 0 and " . $sale['balance'];
    }
    
    if (empty($payment_method)) {
        $errors[] = "Payment method is required";
    }
    
    if (empty($errors)) {
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Update original sale
            $new_balance = $sale['balance'] - $amount;
            $status = $new_balance <= 0 ? 'fully-paid' : 'to balance';
            
            $update_sale = $conn->prepare("
                UPDATE sales 
                SET amount_paid = amount_paid + ?, 
                    balance = ?,
                    status = ?
                WHERE id = ?
            ");
            $update_sale->bind_param("ddsi", $amount, $new_balance, $status, $sale_id);
            $update_sale->execute();
            
            // Create balance payment record
            $balance_receipt_ref = "BAL-" . time() . "-" . $sale_id;
            
            $insert_payment = $conn->prepare("
                INSERT INTO balance_payments (
                    original_sale_id, 
                    amount, 
                    payment_date, 
                    cashier_id, 
                    receipt_reference
                ) VALUES (?, ?, NOW(), ?, ?)
            ");
            $insert_payment->bind_param("idis", 
                $sale_id, 
                $amount, 
                $_SESSION['user_id'], 
                $balance_receipt_ref
            );
            $insert_payment->execute();
            
            $conn->commit();
            
            // Generate receipt
            $_SESSION['balance_receipt'] = [
                'customer_name' => $customer['name'],
                'customer_phone' => $customer['phone'],
                'original_receipt_id' => $sale_id,
                'balance_receipt_ref' => $balance_receipt_ref,
                'amount_paid' => $amount,
                'payment_method' => $payment_method,
                'cashier' => $_SESSION['full_name'],
                'date' => date('Y-m-d H:i:s')
            ];
            
            header("Location: balance_receipt.php");
            exit();
            
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = "Error processing payment: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balance Payment - <?= htmlspecialchars($customer['name']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #2c3e50; --secondary: #3498db; --success: #27ae60; --warning: #f39c12; }
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .card { background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); margin-bottom: 30px; }
        .card-header { background: var(--primary); color: white; padding: 20px; border-radius: 15px 15px 0 0; }
        .card-body { padding: 25px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; }
        .btn { padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-secondary { background: var(--secondary); color: white; }
        .payment-info { background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .payment-row { display: flex; justify-content: space-between; margin-bottom: 10px; }
        .amount-due { font-size: 1.5rem; font-weight: 700; color: #e74c3c; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-money-bill-wave"></i> Balance Payment</h2>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="error">
                        <?php foreach ($errors as $error): ?>
                            <p><?= $error ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <div class="payment-info">
                    <div class="payment-row">
                        <span>Customer:</span>
                        <span><strong><?= htmlspecialchars($customer['name']) ?></strong></span>
                    </div>
                    <div class="payment-row">
                        <span>Original Receipt ID:</span>
                        <span><strong>#<?= $sale_id ?></strong></span>
                    </div>
                    <div class="payment-row">
                        <span>Original Amount:</span>
                        <span><strong>₦<?= number_format($sale['total'], 2) ?></strong></span>
                    </div>
                    <div class="payment-row">
                        <span>Amount Paid:</span>
                        <span><strong>₦<?= number_format($sale['amount_paid'], 2) ?></strong></span>
                    </div>
                    <div class="payment-row">
                        <span>Balance Due:</span>
                        <span class="amount-due">₦<?= number_format($sale['balance'], 2) ?></span>
                    </div>
                </div>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="amount">Payment Amount *</label>
                        <input type="number" id="amount" name="amount" class="form-control" 
                               step="0.01" min="0.01" max="<?= $sale['balance'] ?>" 
                               value="<?= $sale['balance'] ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="payment_method">Payment Method *</label>
                        <select id="payment_method" name="payment_method" class="form-control" required>
                            <option value="cash">Cash</option>
                            <option value="credit_card">Credit Card</option>
                            <option value="transfer">Bank Transfer</option>
                            <option value="mobile_money">Mobile Money</option>
                        </select>
                    </div>
                    
                    <div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check-circle"></i> Process Payment
                        </button>
                        <a href="customer_transactions.php?id=<?= $customer_id ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>