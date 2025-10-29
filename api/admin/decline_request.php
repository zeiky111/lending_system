<?php
session_start();
require '../../dbcon.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Access denied. Admin only.");
}

if (isset($_GET['id'])) {
    $request_id = $_GET['id'];

    $stmt = $pdo->prepare("UPDATE borrow_request SET status = 'declined' WHERE request_id = ?");
    $stmt->execute([$request_id]);

    $_SESSION['message'] = "Request declined.";
    header("Location: borrow_equipments.php");
    exit;
}
?>
