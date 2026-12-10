<?php
require_once 'xuly.php';

$amount = $_POST['amount'] ?? '';
$method = $_POST['payment_method'] ?? '';
$payments =[
    'visa' => new VisaPayment(),
    'momo' => new MomoPayment(),
    'paypal' => new PaypalPayment()
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ket qua</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
 
</head>
<body class="bg-light">
    <div class="container mt-5 content-center radius-3 p-5 bg-white shadow-md">
        <h3 class="text-success text-info mb-4">Ket qua</h3>
        <?php $payments[$method]->pay($amount) ; ?>
        <a href="index.php" class="btn btn-primary mt-3">Quay lai</a>
    </div>
</body>
</html>




