<?php
require 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: client_login.php");
    exit;
}
$mediaRes = $conn->query("SELECT * FROM media ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Gallery - Studio 360</title>
  <style>
    body { background:#111; color:#fff; font-family:Arial; margin:0; }
    header { background:#000; padding:15px 20px; display:flex; justify-content:space-between; }
    a { color:#ff6600; }
    .container { max-width:1100px; margin:20px auto; padding:0 15px; }
    .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:15px; }
    .card { background:#222; padding:10px; border-radius:6px; }
    img, video { width:100%; border-radius:4px; }
    button { padding:7px 10px; background:#ff6600; border:none; border-radius:4px; color:#fff; cursor:pointer; margin-top:5px; }
  </style>
</head>
<body>
<header>
  <div>Gallery - Studio 360</div>
  <div>
    <a href="client_dashboard.php">Dashboard</a> |
    <a href="booking_history.php">Bookings</a> |
    <a href="logout.php">Logout</a>
  </div>
</header>

<div class="container">
  <h2>Your Gallery</h2>
  <div class="grid">
    <?php if($mediaRes && $mediaRes->num_rows): while($m = $mediaRes->fetch_assoc()): ?>
      <div class="card">
        <h4><?= htmlspecialchars($m['title']) ?></h4>
        <?php if($m['file_type'] === 'image'): ?>
          <img src="<?= htmlspecialchars($m['filename']) ?>" alt="">
        <?php else: ?>
          <video src="<?= htmlspecialchars($m['filename']) ?>" controls></video>
        <?php endif; ?>
        <form method="get" action="download.php">
          <input type="hidden" name="id" value="<?= $m['id'] ?>">
          <button type="submit">Download</button>
        </form>
      </div>
    <?php endwhile; else: ?>
      <p>No media uploaded yet.</p>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
