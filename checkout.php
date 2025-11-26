<?php
require 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: client_login.php");
    exit;
}

if (!isset($_SESSION['cart']) || !count($_SESSION['cart'])) {
    header("Location: client_dashboard.php");
    exit;
}

$uid = $_SESSION['user_id'];
$cart_ids = $_SESSION['cart'];

$ids_str = implode(",", array_map('intval', $cart_ids));
$sessionsRes = $conn->query("SELECT * FROM sessions WHERE id IN ($ids_str)");

$total = 0;
$items = [];
while ($row = $sessionsRes->fetch_assoc()) {
    $items[] = $row;
    $total += (float)$row['price'];
}

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_payment'])) {

    // INSERT BOOKING
    $stmt = $conn->prepare("
        INSERT INTO bookings (user_id, total_amount, payment_status)
        VALUES (?, ?, 'paid')
    ");
    $stmt->bind_param("id", $uid, $total);
    $stmt->execute();
    $booking_id = $stmt->insert_id;

    // INSERT BOOKING ITEMS
    foreach ($items as $it) {
        $sid = $it['id'];
        $quantity = 1;

        $stmt2 = $conn->prepare("
            INSERT INTO booking_items (booking_id, session_id, quantity)
            VALUES (?, ?, ?)
        ");
        $stmt2->bind_param("iii", $booking_id, $sid, $quantity);
        $stmt2->execute();
    }

    $_SESSION['cart'] = [];
    $msg = "Booking confirmed! Booking ID: #" . $booking_id;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <style>
        body { background:#111; color:#fff; font-family:Arial; margin:0; }
        .container { max-width:700px; margin:30px auto; background:#222; padding:20px; border-radius:8px; }
        button { padding:10px 15px; background:#ff6600; border:none; color:#fff; cursor:pointer; }
        img { max-width:200px; background:white; }
    </style>
</head>
<body>

<div class="container">
    <h2>Checkout & Payment</h2>

    <?php if($msg): ?>
        <h3 style="color:#0f0;"><?= $msg ?></h3>
    <?php endif; ?>

    <h3>Sessions</h3>
    <ul>
        <?php foreach($items as $it): ?>
            <li><?= $it['session_name'] ?> — ₹<?= $it['price'] ?></li>
        <?php endforeach; ?>
    </ul>

    <p><b>Total: ₹<?= $total ?></b></p>

    <h3>Scan QR to Pay</h3>
    <img src="assets/qr.png">

    <!-- QR Scanner Box -->
    <h3>Or Scan Using Camera</h3>
    <div id="reader" style="width:300px; margin-top:10px;"></div>
    <p id="scan-result" style="color:#55ff55; font-weight:bold; margin-top:10px;"></p>

    <form method="post">
        <button type="submit" name="confirm_payment">I have paid, confirm booking</button>
    </form>
</div>

<!-- QR Scanner Script -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
function onScanSuccess(decodedText) {
    document.getElementById("scan-result").innerText =
        "QR Scanned: " + decodedText;

    // Optional: Auto confirm booking after scan
    // document.querySelector('button[name="confirm_payment"]').click();

    html5QrcodeScanner.clear();
}

var html5QrcodeScanner = new Html5QrcodeScanner(
    "reader",
    { fps: 10, qrbox: 250 }
);

html5QrcodeScanner.render(onScanSuccess);
</script>

</body>
</html>
