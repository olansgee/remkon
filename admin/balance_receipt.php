<?php
// admin/balance_receipt.php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

if (!is_logged_in() || !has_role('cashier')) {
    header("Location: ../index.php");
    exit();
}

if (!isset($_SESSION['balance_receipt'])) {
    header("Location: customers.php");
    exit();
}

$receipt = $_SESSION['balance_receipt'];
unset($_SESSION['balance_receipt']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balance Payment Receipt</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Courier New', monospace; width: 80mm; margin: 0 auto; padding: 10px; }
        .receipt-header { text-align: center; margin-bottom: 15px; }
        .receipt-header h2 { margin: 5px 0; font-size: 18px; }
        .receipt-details { margin-bottom: 15px; }
        .receipt-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .divider { border-top: 1px dashed #000; margin: 10px 0; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; }
        .text-center { text-align: center; }
        .barcode { margin: 15px auto; text-align: center; }
        @media print {
            body { width: 76mm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="receipt-header">
        <h2>BALANCE PAYMENT RECEIPT</h2>
        <div>Reference: <?= $receipt['balance_receipt_ref'] ?></div>
    </div>
    
    <div class="receipt-details">
        <div class="receipt-row">
            <span>Date:</span>
            <span><?= date('M d, Y h:i A', strtotime($receipt['date'])) ?></span>
        </div>
        <div class="receipt-row">
            <span>Customer:</span>
            <span><?= $receipt['customer_name'] ?></span>
        </div>
        <div class="receipt-row">
            <span>Phone:</span>
            <span><?= $receipt['customer_phone'] ?></span>
        </div>
        <div class="receipt-row">
            <span>Original Receipt:</span>
            <span>#<?= $receipt['original_receipt_id'] ?></span>
        </div>
        <div class="receipt-row">
            <span>Payment Method:</span>
            <span><?= ucfirst(str_replace('_', ' ', $receipt['payment_method'])) ?></span>
        </div>
    </div>
    
    <div class="divider"></div>
    
    <div class="receipt-details">
        <div class="receipt-row">
            <span><strong>Amount Paid:</strong></span>
            <span><strong>₦<?= number_format($receipt['amount_paid'], 2) ?></strong></span>
        </div>
    </div>
    
    <div class="divider"></div>
    
    <div class="receipt-details">
        <div class="receipt-row">
            <span>Cashier:</span>
            <span><?= $receipt['cashier'] ?></span>
        </div>
    </div>
    
    <div class="barcode">
        <div class="text-center"><?= $receipt['balance_receipt_ref'] ?></div>
    </div>
    
    <div class="footer">
        <div>Thank you for your payment!</div>
        <div>This receipt confirms balance payment</div>
        <div>on original receipt #<?= $receipt['original_receipt_id'] ?></div>
    </div>
    
    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer;">
            <i class="fas fa-print"></i> Print Receipt
        </button>
        <a href="customer_transactions.php?id=<?= $customer_id ?>" style="display: block; margin-top: 10px;">
            Back to Customer Transactions
        </a>
    </div>
    
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>