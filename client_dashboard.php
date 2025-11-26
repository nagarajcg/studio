<?php
require 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: client_login.php");
    exit;
}

$uid = $_SESSION['user_id'];
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

/* Fetch sessions */
$sessionsRes = $conn->query("SELECT * FROM sessions WHERE is_active=1 ORDER BY id DESC");

/* Fetch cart info */
$cart_ids = $_SESSION['cart'];
$cart_total = 0;
$cart_items = [];

if ($cart_ids) {
    $ids_str = implode(",", array_map('intval', $cart_ids));
    $cartRes = $conn->query("SELECT * FROM sessions WHERE id IN ($ids_str)");
    
    while ($row = $cartRes->fetch_assoc()) {
        $cart_items[] = $row;
        $cart_total += (float)$row['price'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Client Dashboard - Studio 360</title>
  <style>
    body { background:#111; color:#fff; font-family:Arial; margin:0; }
    header { background:#000; padding:15px 20px; display:flex; justify-content:space-between; }
    a { color:#ff6600; }
    .container { max-width:1100px; margin:20px auto; padding:0 15px; }
    .section { background:#222; padding:15px; border-radius:8px; margin-bottom:20px; }
    .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:15px; }
    .card { background:#333; padding:10px; border-radius:6px; }
    button { padding:7px 10px; border:none; border-radius:4px; background:#ff6600; color:#fff; cursor:pointer; }
  </style>
</head>
<body>
<header>
  <div>Client - Studio 360</div>
  <div>
    <?= htmlspecialchars($_SESSION['name']) ?> |
    <a href="gallery.php">View Gallery</a> |
    <a href="booking_history.php">Booking History</a> |
    <a href="feedback.php">Feedback & Ratings</a> |
    <a href="logout.php">Logout</a>
  </div>
</header>

<div class="container">
  <h2>Sessions & Cart</h2>

  <!-- Sessions -->
  <div class="section">
    <h3>Available Sessions (Add to Cart)</h3>
    <div class="grid">

      <?php if($sessionsRes && $sessionsRes->num_rows): ?>
        <?php while($s = $sessionsRes->fetch_assoc()): ?>
        <div class="card">
          
          <!-- FIXED: session_name instead of name -->
          <h4><?= htmlspecialchars($s['session_name']) ?></h4>

          <p><?= nl2br(htmlspecialchars($s['description'])) ?></p>
          <p><b>Price: ₹<?= $s['price'] ?></b></p>

          <?php if(in_array($s['id'], $cart_ids)): ?>
            <p>Already in cart</p>
          <?php else: ?>
            <a href="cart_actions.php?action=add&id=<?= $s['id'] ?>"><button>Add to Cart</button></a>
          <?php endif; ?>

        </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No sessions available.</p>
      <?php endif; ?>

    </div>
  </div>

  <!-- Cart -->
  <div class="section">
    <h3>Your Cart</h3>

    <?php if($cart_items): ?>
      <ul>
        <?php foreach($cart_items as $item): ?>
          <li>
            <!-- FIXED: session_name instead of name -->
            <?= htmlspecialchars($item['session_name']) ?> - ₹<?= $item['price'] ?>
            <a href="cart_actions.php?action=remove&id=<?= $item['id'] ?>">[Remove]</a>
          </li>
        <?php endforeach; ?>
      </ul>

      <p><b>Total: ₹<?= $cart_total ?></b></p>

      <a href="cart_actions.php?action=clear">Clear Cart</a> |
      <a href="checkout.php"><button>Checkout & Book</button></a>

    <?php else: ?>
      <p>Cart is empty.</p>
    <?php endif; ?>

  </div>
</div>
</body>
</html>
