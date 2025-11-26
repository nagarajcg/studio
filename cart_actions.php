<?php
require 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'client') {
    header("Location: client_login.php");
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_GET['action'] ?? '';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'add' && $id) {
    if (!in_array($id, $_SESSION['cart'])) {
        $_SESSION['cart'][] = $id;
    }
} elseif ($action === 'remove' && $id) {
    $_SESSION['cart'] = array_values(array_filter($_SESSION['cart'], fn($sid) => $sid != $id));
} elseif ($action === 'clear') {
    $_SESSION['cart'] = [];
}

header("Location: client_dashboard.php");
exit;
