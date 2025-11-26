<?php
require 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: client_login.php");
    exit;
}

$uid = $_SESSION['user_id'];
$msg = "";

// handle feedback submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $session_id = (int)($_POST['session_id'] ?? 0);
    $rating     = (int)($_POST['rating'] ?? 0);
    $comment    = $_POST['comment'] ?? '';

    if ($session_id && $rating >=1 && $rating <=5) {
        $stmt = $conn->prepare("INSERT INTO feedback (user_id,session_id,rating,comment) VALUES (?,?,?,?)");
        $stmt->bind_param("iiis", $uid, $session_id, $rating, $comment);
        $stmt->execute();
        $msg = "Feedback submitted.";
    }
}

// get sessions for dropdown
$sessions = $conn->query("SELECT * FROM sessions WHERE is_active=1");

// get ratings summary
$summary = $conn->query("
    SELECT s.id,s.name, AVG(f.rating) as avg_rating, COUNT(f.id) as total
    FROM sessions s
    LEFT JOIN feedback f ON s.id=f.session_id
    GROUP BY s.id
");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Feedback & Ratings - Studio 360</title>
  <style>
    body { background:#111; color:#fff; font-family:Arial; margin:0; }
    header { background:#000; padding:15px 20px; display:flex; justify-content:space-between; }
    a { color:#ff6600; }
    .container { max-width:900px; margin:20px auto; padding:0 15px; }
    .section { background:#222; padding:15px; border-radius:8px; margin-bottom:20px; }
    input, select, textarea { width:100%; padding:7px; margin-bottom:8px; border:none; border-radius:4px; }
    button { padding:8px 14px; background:#ff6600; border:none; border-radius:4px; color:#fff; cursor:pointer; }
    .success { color:#55ff55; margin-bottom:10px; }
    table { width:100%; border-collapse:collapse;}
    th, td { border-bottom:1px solid #444; padding:6px; text-align:left;}
  </style>
</head>
<body>
<header>
  <div>Feedback & Ratings</div>
  <div>
    <a href="client_dashboard.php">Dashboard</a> |
    <a href="gallery.php">Gallery</a> |
    <a href="booking_history.php">Bookings</a> |
    <a href="logout.php">Logout</a>
  </div>
</header>

<div class="container">
  <div class="section">
    <h3>Give Feedback on a Session</h3>
    <?php if($msg): ?><div class="success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <form method="post">
      <select name="session_id" required>
        <option value="">Select Session</option>
        <?php while($s = $sessions->fetch_assoc()): ?>
          <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
        <?php endwhile; ?>
      </select>
      <input type="number" name="rating" min="1" max="5" placeholder="Rating (1-5)" required>
      <textarea name="comment" placeholder="Your comments"></textarea>
      <button type="submit">Submit Feedback</button>
    </form>
  </div>

  <div class="section">
    <h3>Session Ratings</h3>
    <table>
      <tr><th>Session</th><th>Average Rating</th><th>Total Feedback</th></tr>
      <?php if($summary && $summary->num_rows): while($r = $summary->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($r['name']) ?></td>
          <td><?= $r['avg_rating'] ? number_format($r['avg_rating'],1) : '-' ?></td>
          <td><?= $r['total'] ?></td>
        </tr>
      <?php endwhile; else: ?>
        <tr><td colspan="3">No feedback yet.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</div>
</body>
</html>
