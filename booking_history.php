<?php
require 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: client_login.php");
    exit;
}

$uid = $_SESSION['user_id'];

$bookings = $conn->query("
    SELECT * FROM bookings 
    WHERE user_id = $uid 
    ORDER BY created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Booking History</title>
  <style>
    body { background:#111; color:#fff; font-family:Arial; margin:0; }
    .container { max-width:800px; margin:20px auto; background:#222; padding:20px; border-radius:8px; }
    table { width:100%; border-collapse:collapse; }
    th, td { padding:10px; border-bottom:1px solid #444; }
  </style>
</head>
<body>

<div class="container">
  <h2>Your Bookings</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>Sessions</th>
      <th>Total</th>
      <th>Payment</th>
      <th>Date</th>
    </tr>

    <?php while ($b = $bookings->fetch_assoc()): ?>
      <tr>
        <td><?= $b['id'] ?></td>

        <td>
        <?php
        $bid = $b['id'];
        $s = $conn->query("
            SELECT s.session_name
            FROM booking_items bi
            JOIN sessions s ON bi.session_id = s.id
            WHERE bi.booking_id = $bid
        ");
        while($row = $s->fetch_assoc()):
        ?>
            • <?= $row['session_name'] ?><br>
        <?php endwhile; ?>
        </td>

        <td>₹<?= $b['total_amount'] ?></td>
        <td><?= $b['payment_status'] ?></td>
        <td><?= $b['created_at'] ?></td>
      </tr>
    <?php endwhile; ?>

  </table>

</div>

</body>
</html>
