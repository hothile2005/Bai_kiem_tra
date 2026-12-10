<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Thong bao</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5 content-center radius-3 p-5 bg-white shadow-md">
        <form action="result.php" method="POST" class="container mt-5 success-bg">
            <label for="amount">Nhập số tiền:</label>
            <input type="number" name="amount" id="amount" class="form-control mb-3" required>         
            <p>Chọn phương thức thanh toán:</p>

            <label>
                <input type="radio" name="payment_method" value="visa" required>
                Visa
            </label>

            <label>
                <input type="radio" name="payment_method" value="momo">
                MoMo
            </label>

            <label>
                <input type="radio" name="payment_method" value="paypal">
                PayPal
            </label>

            <button class="btn btn-primary" type="submit" id="submit" name="submit ">Thanh toán</button>
        </form>
    </div>
</body>
</html>
