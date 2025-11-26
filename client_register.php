<?php
require 'config.php';
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $pass  = $_POST['password'] ?? '';
    $phone = $_POST['phone'] ?? '';

    if (!$name || !$email || !$pass) {
        $error = "All fields are required.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $error = "Email already registered.";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name,email,password,role,phone) VALUES (?,?,?,'client',?)");
            $stmt->bind_param("ssss", $name, $email, $hash, $phone);
            if ($stmt->execute()) {
                $success = "Registered successfully. Please login.";
            } else {
                $error = "Error: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Client Register - Studio 360</title>
  <style>
    body { background:#111; color:#fff; font-family:Arial; margin:0; }
    .box { max-width:400px; margin:80px auto; background:#222; padding:20px; border-radius:8px; }
    input { width:100%; padding:10px; margin-bottom:10px; border:none; border-radius:4px; }
    button { width:100%; padding:10px; background:#ff6600; border:none; color:#fff; border-radius:4px; cursor:pointer; }
    .error { color:#ff5555; margin-bottom:10px; }
    .success { color:#55ff55; margin-bottom:10px; }
    a { color:#ff6600; }
  </style>
</head>
<body>
<div class="box">
  <h2>Client Register</h2>
  <?php if($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <?php if($success): ?><div class="success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
  <form method="post">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phone" placeholder="Phone">
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Register</button>
  </form>
  <p><a href="client_login.php">← Back to Login</a></p>
</div>
</body>
</html>
