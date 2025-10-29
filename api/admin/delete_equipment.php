<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: /lending_system/dashboard.php");
    exit;
}

include('../../dbcon.php');
$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM equipment WHERE equipment_id = ?");
$stmt->execute([$id]);

$_SESSION['message'] = "Equipment deleted successfully!";
header("Location: /lending_system/api/admin/manage_equipment.php");
exit;
?>
