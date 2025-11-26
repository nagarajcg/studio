<?php
require 'config.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $pass  = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND role='client' LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (password_verify($pass, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['name']    = $user['name'];
            header("Location: client_dashboard.php");
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Client not found.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Client Login - Studio 360</title>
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
  <h2>Client Login</h2>
  <?php if($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
  <p>No account? <a href="client_register.php">Register</a></p>
  <p><a href="index.php">← Back to Home</a></p>
</div>
</body>
</html>
