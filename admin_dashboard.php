<?php
require 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

$upload_error = "";
$session_error = "";

/* ---------- Handle media upload ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_media'])) {
    $title = $_POST['title'] ?? '';
    $file_type = $_POST['file_type'] ?? 'image';

    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $upload_error = "File upload error.";
    } else {
        $allowed = [
            'image' => ['image/jpeg', 'image/png', 'image/jpg'],
            'video' => ['video/mp4', 'video/quicktime']
        ];
        
        $tmp  = $_FILES['file']['tmp_name'];
        $name = basename($_FILES['file']['name']);
        $mime = mime_content_type($tmp);

        if (!in_array($mime, $allowed[$file_type])) {
            $upload_error = "Invalid file type for $file_type.";
        } else {
            $dir = $file_type === 'image' ? 'uploads/images/' : 'uploads/videos/';
            if (!is_dir($dir)) mkdir($dir, 0777, true);

            $newName = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "_", $name);
            $path = $dir . $newName;

            if (move_uploaded_file($tmp, $path)) {
                $stmt = $conn->prepare("INSERT INTO media (title,filename,file_type,uploaded_by) VALUES (?,?,?,?)");
                $uid = $_SESSION['user_id'];
                $stmt->bind_param("sssi", $title, $path, $file_type, $uid);
                $stmt->execute();
            } else {
                $upload_error = "Unable to move file.";
            }
        }
    }
}

/* ---------- Handle add session ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_session'])) {
    $name = $_POST['session_name'] ?? '';
    $desc = $_POST['session_desc'] ?? '';
    $price = $_POST['session_price'] ?? '';

    if (!$name || !$price) {
        $session_error = "Session name and price are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO sessions (session_name, description, price, is_active) VALUES (?, ?, ?, 1)");
        $stmt->bind_param("ssd", $name, $desc, $price);

        if ($stmt->execute()) {
            $session_error = "<span style='color:lightgreen;'>Session added successfully!</span>";
        } else {
            $session_error = "<span style='color:red;'>Error: " . $stmt->error . "</span>";
        }
    }
}

/* ---------- Handle delete session ---------- */
if (isset($_GET['delete_session'])) {
    $id = (int)$_GET['delete_session'];
    $conn->query("DELETE FROM sessions WHERE id=$id");
    header("Location: admin_dashboard.php");
    exit;
}

/* ---------- Handle delete media ---------- */
if (isset($_GET['delete_media'])) {
    $id = (int)$_GET['delete_media'];
    $res = $conn->query("SELECT filename FROM media WHERE id=$id");
    if ($res && $res->num_rows == 1) {
        $row = $res->fetch_assoc();
        if (file_exists($row['filename'])) unlink($row['filename']);
    }
    $conn->query("DELETE FROM media WHERE id=$id");
    header("Location: admin_dashboard.php");
    exit;
}

/* ---------- Fetch Data ---------- */
$mediaRes    = $conn->query("SELECT * FROM media ORDER BY id DESC");
$sessionsRes = $conn->query("SELECT * FROM sessions WHERE is_active = 1 ORDER BY id DESC");
$bookingsRes = $conn->query("
    SELECT b.*, u.name AS client_name 
    FROM bookings b 
    JOIN users u ON b.user_id = u.id 
    ORDER BY b.created_at DESC
");
$contactsRes = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Studio 360</title>
    <style>
        body { background:#111; color:#fff; font-family:Arial; margin:0; }
        header { background:#000; padding:15px 20px; display:flex; justify-content:space-between; }
        a { color:#ff6600; }
        .container { max-width:1100px; margin:20px auto; padding:0 15px; }
        .section { background:#222; padding:15px; border-radius:8px; margin-bottom:20px; }
        input, select, textarea { width:100%; padding:7px; margin-bottom:10px; border:none; border-radius:4px; }
        button { padding:8px 14px; background:#ff6600; border:none; border-radius:4px; color:#fff; cursor:pointer; }
        table { width:100%; border-collapse:collapse; margin-top:10px; font-size:14px; }
        th, td { border-bottom:1px solid #444; padding:6px; text-align:left; }
        .error { color:#ff5555; }
        img, video { max-width:120px; border-radius:4px; }
        .flex { display:flex; gap:10px; flex-wrap:wrap; }
    </style>
</head>
<body>

<header>
    <div>Admin - Studio 360</div>
    <div>
        <?= htmlspecialchars($_SESSION['name']) ?> |
        <a href="logout.php">Logout</a>
    </div>
</header>

<div class="container">

    <h2>Admin Dashboard</h2>

    <!-- Payment QR -->
    <div class="section">
        <h3>Payment QR & Contact Info</h3>
        <div class="flex">
            <div>
                <p>Scan this QR:</p>
                <img src="assets/qr.png" style="max-width:200px;background:#fff;">
            </div>
            <div>
                <p><b>Payment Details:</b></p>
                <p>UPI: <b>studio360@upi</b></p>
                <p>Phone: +91-9876543210</p>
            </div>
        </div>
    </div>

    <!-- Sessions -->
    <div class="section">
        <h3>Session Packages</h3>

        <?= $session_error ?>

        <form method="POST">
            <input type="text" name="session_name" placeholder="Session name" required>
            <textarea name="session_desc" placeholder="Description"></textarea>
            <input type="number" name="session_price" step="0.01" placeholder="Price" required>
            <button name="add_session">Add Session</button>
        </form>

        <table>
            <tr><th>ID</th><th>Name</th><th>Price</th><th>Action</th></tr>

            <?php if ($sessionsRes->num_rows): ?>
                <?php while ($s = $sessionsRes->fetch_assoc()): ?>
                    <tr>
                        <td><?= $s['id'] ?></td>
                        <td><?= htmlspecialchars($s['session_name']) ?></td>
                        <td>₹<?= $s['price'] ?></td>
                        <td><a href="?delete_session=<?= $s['id'] ?>" onclick="return confirm('Delete session?')">Delete</a></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">No sessions found.</td></tr>
            <?php endif; ?>
        </table>
    </div>

    <!-- Media -->
    <div class="section">
        <h3>Gallery Media</h3>

        <?php if($upload_error): ?><div class="error"><?= $upload_error ?></div><?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="Title" required>
            <select name="file_type">
                <option value="image">Image</option>
                <option value="video">Video</option>
            </select>
            <input type="file" name="file" required>
            <button name="upload_media">Upload</button>
        </form>

        <table>
            <tr><th>ID</th><th>Preview</th><th>Title</th><th>Type</th><th>Action</th></tr>

            <?php if ($mediaRes->num_rows): ?>
                <?php while ($m = $mediaRes->fetch_assoc()): ?>
                    <tr>
                        <td><?= $m['id'] ?></td>
                        <td>
                            <?php if ($m['file_type'] === 'image'): ?>
                                <img src="<?= $m['filename'] ?>">
                            <?php else: ?>
                                <video src="<?= $m['filename'] ?>" controls></video>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($m['title']) ?></td>
                        <td><?= $m['file_type'] ?></td>
                        <td><a href="?delete_media=<?= $m['id'] ?>" onclick="return confirm('Delete media?')">Delete</a></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">No media found.</td></tr>
            <?php endif; ?>
        </table>
    </div>

    <!-- Bookings -->
    <div class="section">
        <h3>Bookings & Payments</h3>

        <table>
            <tr>
                <th>ID</th><th>Client</th><th>Total</th><th>Status</th><th>Payment</th><th>Date</th>
            </tr>

            <?php if ($bookingsRes->num_rows): ?>
                <?php while ($b = $bookingsRes->fetch_assoc()): ?>
                    <tr>
                        <td><?= $b['id'] ?></td>
                        <td><?= htmlspecialchars($b['client_name']) ?></td>
                        <td>₹<?= $b['total_amount'] ?></td>
                        <td><?= $b['payment_status'] ?></td>
                        <td><?= $b['status'] ?></td>
                        <td><?= $b['created_at'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No bookings found.</td></tr>
            <?php endif; ?>
        </table>
    </div>

    <!-- Contact messages -->
    <div class="section">
        <h3>Contact Messages</h3>

        <table>
            <tr><th>Name</th><th>Email</th><th>Message</th><th>Date</th></tr>

            <?php if ($contactsRes->num_rows): ?>
                <?php while ($c = $contactsRes->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['name']) ?></td>
                        <td><?= htmlspecialchars($c['email']) ?></td>
                        <td><?= nl2br(htmlspecialchars($c['message'])) ?></td>
                        <td><?= $c['created_at'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">No messages found.</td></tr>
            <?php endif; ?>
        </table>
    </div>

</div>
</body>
</html>
