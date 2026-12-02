<?php session_start(); if(!isset($_SESSION['logged_in'])) header('Location: login.php'); require 'db.php'; $pkgs=$conn->query("SELECT * FROM packages"); ?>
<!DOCTYPE html><html><head><title>Packages</title>
<style>body{font-family:Arial;background:#f1f5f9;padding:30px}.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}.card{background:white;padding:20px;border-radius:12px;box-shadow:0 4px 10px rgba(0,0,0,.1)}.card h3{margin:0}.price{font-size:28px;color:#22c55e;font-weight:bold}button{background:#0f172a;color:white;padding:10px;width:100%;border:none;border-radius:8px;margin-top:10px;cursor:pointer}</style>
</head><body>
<h2>Welcome <?php echo $_SESSION['user_email']; ?> - Choose Package</h2>
<div class="grid">
<?php while($p=$pkgs->fetch_assoc()){ ?>
<div class="card">
<h3><?php echo $p['name']; ?></h3>
<p><?php echo $p['duration']; ?></p>
<div class="price">Rs. <?php echo $p['price']; ?></div>
<p><?php echo $p['features']; ?></p>
<button onclick="location.href='checkout.php?id=<?php echo $p['id']; ?>'">Pay Now</button>
</div>
<?php } ?>
</div>
</body></html>