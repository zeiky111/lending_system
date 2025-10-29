<?php
session_start();
require __DIR__ . '/../../dbcon.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['message'] = 'You must log in first!';
        header('Location: /lending_system/login.php');
        exit;
    }

    $user_id = (int) $_SESSION['user_id'];
    $equipment_id = isset($_POST['equipment_id']) ? (int) $_POST['equipment_id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 0;
    $borrow_date_raw = isset($_POST['borrow_date']) ? trim($_POST['borrow_date']) : '';
    $return_date_raw = isset($_POST['return_date']) ? trim($_POST['return_date']) : '';

    // Validate dates (expect YYYY-MM-DD)
    $borrow_date = null;
    $return_date = null;
    if ($borrow_date_raw !== '') {
        $d = DateTime::createFromFormat('Y-m-d', $borrow_date_raw);
        if ($d && $d->format('Y-m-d') === $borrow_date_raw) {
            $borrow_date = $d->format('Y-m-d');
        }
    }
    if ($return_date_raw !== '') {
        $d2 = DateTime::createFromFormat('Y-m-d', $return_date_raw);
        if ($d2 && $d2->format('Y-m-d') === $return_date_raw) {
            $return_date = $d2->format('Y-m-d');
        }
    }

    if (!$borrow_date || !$return_date) {
        $_SESSION['message'] = 'Please provide valid borrow and return dates.';
        header('Location: /lending_system/api/user/view_equipment.php?id=' . $equipment_id);
        exit;
    }

    // Ensure borrow_date <= return_date
    if (strtotime($borrow_date) > strtotime($return_date)) {
        $_SESSION['message'] = 'Return date must be the same or after borrow date.';
        header('Location: /lending_system/api/user/view_equipment.php?id=' . $equipment_id);
        exit;
    }

    if ($equipment_id <= 0 || $quantity <= 0) {
        $_SESSION['message'] = 'Invalid equipment or quantity.';
        header('Location: /lending_system/api/user/view_equipment.php');
        exit;
    }

    // Fetch equipment and compute remaining (considering approved borrows)
    $stmt = $pdo->prepare('SELECT quantity FROM equipment WHERE equipment_id = ?');
    $stmt->execute([$equipment_id]);
    $equipment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$equipment) {
        $_SESSION['message'] = 'Equipment not found.';
        header('Location: /lending_system/api/user/view_equipment.php');
        exit;
    }

    $stmt = $pdo->prepare("SELECT COALESCE(SUM(quantity),0) AS borrowed FROM borrow_request WHERE equipment_id = ? AND status = 'approved'");
    $stmt->execute([$equipment_id]);
    $borrowed = (int) ($stmt->fetch(PDO::FETCH_ASSOC)['borrowed'] ?? 0);

    $remaining = (int) $equipment['quantity'] - $borrowed;
    if ($quantity > $remaining) {
        $_SESSION['message'] = 'Not enough stock available.';
        header('Location: /lending_system/api/user/view_equipment.php?id=' . $equipment_id);
        exit;
    }

    // Insert borrow request (set status to pending and record request time, include borrow/return dates)
    $stmt = $pdo->prepare("INSERT INTO borrow_request (user_id, equipment_id, quantity, date_requested, borrow_date, return_date, status) VALUES (?, ?, ?, NOW(), ?, ?, 'pending')");
    $stmt->execute([$user_id, $equipment_id, $quantity, $borrow_date, $return_date]);

    $_SESSION['message'] = 'Borrow request submitted successfully!';
    header('Location: /lending_system/api/user/view_requests.php');
    exit;
}
?>
