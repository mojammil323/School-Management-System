<?php
// admission_receipt.php
session_start();

// Ensure session variables exist before using them
$name = isset($_SESSION['name']) ? $_SESSION['name'] : 'N/A';
$amount = isset($_SESSION['amount']) ? $_SESSION['amount'] : 'N/A';
$class = isset($_SESSION['class']) ? $_SESSION['class'] : 'N/A';
$payment_method = isset($_SESSION['payment_method']) ? $_SESSION['payment_method'] : 'N/A';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Receipt</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .receipt-card {
            max-width: 500px;
            margin: auto;
        }
        @media print {
            body * {
                visibility: hidden;
            }
            #receiptContent, #receiptContent * {
                visibility: visible;
            }
            #receiptContent {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .btn {
                display: none;
            }
        }
    </style>
</head>

<body>
    <?php include_once "includes/header.php"; ?>

    <div class="container vh-100 d-flex align-items-center justify-content-center">
        <div class="card shadow receipt-card">
            <h2 class="text-center mt-3">Admission Receipt</h2>
            <div id="receiptContent" class="p-4 border rounded bg-light">
                <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
                <p><strong>Class:</strong> <?php echo htmlspecialchars($class); ?></p>
                <p><strong>Amount Paid:</strong> <?php echo htmlspecialchars($amount); ?> INR</p>
                <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($payment_method); ?></p>
                <p class="text-success">Thank you for your admission!</p>
            </div>
            <div class="text-center mb-3">
                <button onclick="window.print()" class="btn btn-primary mt-3">Print Receipt</button>
            </div>
        </div>
    </div>

    <?php include_once "includes/footer.php"; ?>

</body>
</html>
