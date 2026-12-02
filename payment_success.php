<?php
session_start();
require 'db.php';

$email = $_SESSION['otp_email'] ?? 'guest@gmail.com';
$package_id = intval($_POST['package_id'] ?? 1);
$amount = floatval($_POST['price'] ?? 2500);
$package_name = $_POST['package_name'] ?? 'Basic';

// Create fake stripe id for demo (since no real Stripe)
$stripe_id = 'pay_'.uniqid().'_'.rand(1000,9999);
$status = 'completed';

// Insert to YOUR table structure
$stmt = $conn->prepare("INSERT INTO payments (user_email, package_id, amount, stripe_payment_id, status) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("siiss", $email, $package_id, $amount, $stripe_id, $status);

if($stmt->execute()){
    $msg = "Payment Saved Successfully!";
} else {
    $msg = "Error: ".$stmt->error;
}
?>
<!DOCTYPE html>
<html>
<head><title>Payment Success</title>
<style>
body{font-family:Arial;background:#eef2ff;padding:40px}
.card{background:white;padding:35px;border-radius:12px;max-width:520px;margin:auto;box-shadow:0 6px 18px rgba(0,0,0,0.1);text-align:center}
h1{color:#00a651} .detail{text-align:left;background:#f8f9ff;padding:15px;border-radius:8px;margin:15px 0}
.price{font-size:22px;color:green;font-weight:bold}
a.btn{display:inline-block;padding:10px 20px;background:#111;color:white;text-decoration:none;border-radius:6px;margin:5px}
</style>
</head>
<body>
<div class="card">
<h1>✓ <?php echo $msg; ?></h1>
<div class="detail">
<p><b>Email:</b> <?php echo htmlspecialchars($email); ?></p>
<p><b>Package:</b> <?php echo htmlspecialchars($package_name); ?> (ID: <?php echo $package_id; ?>)</p>
<p><b>Amount:</b> <span class="price">Rs. <?php echo number_format($amount,2); ?></span></p>
<p><b>Payment ID:</b> <?php echo $stripe_id; ?></p>
<p><b>Status:</b> <span style="color:green;font-weight:bold"><?php echo $status; ?></span></p>
</div>
<a class="btn" href="packages.php">Back to Packages</a>
<a class="btn" href="logout.php">Logout</a>
</div>
</body>
</html>