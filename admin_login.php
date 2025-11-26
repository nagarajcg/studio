<?php
require 'config.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $pass  = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND role='admin' LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (password_verify($pass, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['name']    = $user['name'];
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Admin not found.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Login - Studio 360</title>
  <style>
    body { background:#111; color:#fff; font-family:Arial; margin:0; }
    .box { max-width:400px; margin:80px auto; background:#222; padding:20px; border-radius:8px; }
    input { width:100%; padding:10px; margin-bottom:10px; border:none; border-radius:4px; }
    button { width:100%; padding:10px; background:#ff6600; border:none; color:#fff; border-radius:4px; cursor:pointer; }
    .error { color:#ff5555; margin-bottom:10px; }
    a { color:#ff6600; }
  </style>
</head>
<body>
<div class="box">
  <h2>Admin Login</h2>
  <?php if($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post">
    <input type="email" name="email" placeholder="Admin Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
  <p><a href="index.php">← Back to Home</a></p>
</div>
</body>
</html>
<!-- Add New Session -->
<div class="upload-box">
    <h3>Add New Photography Session</h3>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_session'])) {
        $session_name = $_POST['session_name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? 0;

        $stmt = $conn->prepare("INSERT INTO sessions (session_name, description, price, is_active) VALUES (?, ?, ?, 1)");
        $stmt->bind_param("ssd", $session_name, $description, $price);
        
        if ($stmt->execute()) {
            echo "<p style='color:lightgreen;'>Session added successfully!</p>";
        } else {
            echo "<p style='color:red;'>Error adding session.</p>";
        }
    }
    ?>

    <form method="post">
        <input type="text" name="session_name" placeholder="Session Name" required>
        <textarea name="description" placeholder="Description" required></textarea>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <button type="submit" name="add_session">Add Session</button>
    </form>
</div>
