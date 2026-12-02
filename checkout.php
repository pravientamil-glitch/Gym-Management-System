
<?php
session_start();
require 'db.php';
if(!isset($_SESSION['otp_email'])){
    header("Location: login.php"); exit;
}
$id = intval($_GET['id'] ?? 1);
$result = $conn->query("SELECT * FROM packages WHERE id=$id");
$package = $result->fetch_assoc();
if(!$package){
    // If no DB table, use default data
    $packages = [
        1=>['name'=>'Basic','duration'=>'1 Month','price'=>2500,'features'=>'Gym Access, Locker'],
        2=>['name'=>'Standard','duration'=>'3 Months','price'=>6500,'features'=>'Gym + Cardio + Diet Plan'],
        3=>['name'=>'Premium','duration'=>'6 Months','price'=>12000,'features'=>'All Access + Personal Trainer + Steam']
    ];
    $package = $packages[$id] ?? $packages[1];
}
?>
<!DOCTYPE html>
<html>
<head><title>Checkout</title>
<style>
body{font-family:Arial;background:#eef2ff;padding:40px}
.card{background:white;padding:30px;border-radius:10px;max-width:500px;margin:auto;box-shadow:0 4px 12px rgba(0,0,0,0.1)}
h2{color:#333} .price{color:green;font-size:24px;font-weight:bold}
button{background:#111;color:white;padding:12px 20px;width:100%;border:none;border-radius:6px;cursor:pointer;font-size:16px}
button:hover{background:#333}
</style>
</head>
<body>
<div class="card">
<h2>Checkout - <?php echo $package['name']; ?></h2>
<p>Email: <b><?php echo $_SESSION['otp_email']; ?></b></p>
<p>Package: <?php echo $package['name']." - ".$package['duration']; ?></p>
<p>Features: <?php echo $package['features']; ?></p>
<p class="price">Rs. <?php echo number_format($package['price'],2); ?></p>
<hr>
<form action="payment_success.php" method="POST">
<input type="hidden" name="package_id" value="<?php echo $id; ?>">
<input type="hidden" name="price" value="<?php echo $package['price']; ?>">
<input type="hidden" name="package_name" value="<?php echo $package['name']; ?>">
<button type="submit">Confirm & Pay Rs. <?php echo $package['price']; ?></button>
</form>
<p style="text-align:center;margin-top:15px"><a href="packages.php">Back to Packages</a></p>
</div>
</body>
</html>







































