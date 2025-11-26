<?php require 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Studio 360 - Home</title>
  <style>
    body { margin:0; font-family:Arial,sans-serif; background:#111; color:#fff; }
    header { background:#000; padding:15px 20px; display:flex; justify-content:space-between; }
    a { color:#ff6600; text-decoration:none; }
    .container { max-width:1000px; margin:40px auto; padding:0 15px; }
    .btn { padding:10px 18px; border-radius:4px; border:none; cursor:pointer; font-size:16px; }
    .btn-orange { background:#ff6600; color:#fff; }
    .btn-outline { background:transparent; border:1px solid #ff6600; color:#ff6600; }
    .cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:20px; margin-top:30px; }
    .card { background:#222; padding:20px; border-radius:8px; }
  </style>
</head>
<body>
<header>
  <div>Studio 360</div>
  <nav>
    <a href="admin_login.php">Admin Login</a> |
    <a href="client_login.php">Client Login</a>
  </nav>
</header>

<div class="container">
  <h1>Welcome to Studio 360</h1>
  <p>Book photo/video sessions, view gallery, download your media, and pay via QR.</p>

  <div style="margin-top:25px;">
    <a href="admin_login.php"><button class="btn btn-orange">Admin Login</button></a>
    <a href="client_login.php"><button class="btn btn-outline">Client Login</button></a>
  </div>

  <div class="cards">
    <div class="card">
      <h3>Sessions</h3>
      <p>Choose photography & video packages and add to cart.</p>
    </div>
    <div class="card">
      <h3>Gallery</h3>
      <p>Clients can view and download photos & videos after login.</p>
    </div>
    <div class="card">
      <h3>Secure Payments</h3>
      <p>Scan QR code, pay, and see payment details on your bookings.</p>
    </div>
  </div>
</div>
</body>
</html>
