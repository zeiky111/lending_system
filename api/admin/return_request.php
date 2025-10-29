 <?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    $_SESSION['message'] = 'Unauthorized access.';
    header('Location: ../../admin_dashboard.php');
    exit;
}

require '../../dbcon.php';

if (isset($_GET['id'])) {
    $request_id = $_GET['id'];

    try {
        $stmt = $pdo->prepare("SELECT equipment_id, quantity FROM borrow_request WHERE request_id = ? AND status = 'approved'");
        $stmt->execute([$request_id]);
        $request = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$request) {
            $_SESSION['message'] = 'Invalid or already processed request.';
            header('Location: borrow_equipments.php');
            exit;
        }

        $pdo->prepare("UPDATE borrow_request SET status = 'returned', return_date = NOW() WHERE request_id = ?")->execute([$request_id]);

        $pdo->prepare("UPDATE equipment SET quantity = quantity + ? WHERE equipment_id = ?")->execute([$request['quantity'], $request['equipment_id']]);

        $_SESSION['message'] = 'Equipment returned successfully.';
    } catch (Exception $e) {
        $_SESSION['message'] = 'Database error: ' . $e->getMessage();
    }

    header('Location: borrow_equipments.php');
    exit;
} else {
    $_SESSION['message'] = 'Request ID required.';
    header('Location: borrow_equipments.php');
    exit;
}
?>
