<!DOCTYPE html>
<html><head><title>FitZone - Login</title>

<style>
body{font-family:Arial;background:#0f172a;color:white;display:flex;justify-content:center;align-items:center;height:100vh}
.box{background:#1e293b;padding:30px;border-radius:12px;width:350px}
input{width:100%;padding:12px;margin:8px 0;border-radius:8px;border:none}
button{width:100%;padding:12px;background:#22c55e;border:none;border-radius:8px;font-weight:bold;cursor:pointer}
#otpBox{display:none}
</style></head><body>

<div class="box">
<h2>FitZone Gym</h2>
<p>Real OTP Login</p>
<div id="emailBox">
<input type="email" id="email" placeholder="Enter your email">
<button onclick="sendOTP()" id="btn1">Send OTP</button>
</div>

<div id="otpBox">
<input type="text" id="otp" placeholder="Enter 6 digit OTP">
<button onclick="verifyOTP()" id="btn2">Verify & Login</button>
</div>
<p id="msg"></p>
</div>

<script>
async function sendOTP(){
  let email=document.getElementById('email').value;
  document.getElementById('msg').innerText='Sending...';
  let res=await fetch('send_otp.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'email='+email});
  let data=await res.json();
  document.getElementById('msg').innerText=data.message;
  if(data.status=='success'){document.getElementById('emailBox').style.display='none';document.getElementById('otpBox').style.display='block';}
}
async function verifyOTP(){
  let email=document.getElementById('email').value;
  let otp=document.getElementById('otp').value;
  let res=await fetch('verify_otp.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'email='+email+'&otp='+otp});
  let data=await res.json();
  document.getElementById('msg').innerText=data.message;
  if(data.status=='success') location.href='packages.php';
}
</script>
</body></html>


















