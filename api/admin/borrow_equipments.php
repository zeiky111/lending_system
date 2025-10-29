<?php
session_start();
require '../../dbcon.php';
$breadcrumb = ['Dashboard' => '../admin_dashboard.php', 'View Requests' => ''];

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['equipment_id'])) {
    $equipment_id = $_POST['equipment_id'];
    $quantity = $_POST['quantity'];
    $user_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO borrow_request (user_id, equipment_id, quantity, date_requested, status) VALUES (?, ?, ?, NOW(), 'pending')");
    $stmt->execute([$user_id, $equipment_id, $quantity]);

    $_SESSION['message'] = "Borrow request submitted successfully!";
    header("Location: view_requests.php");
    exit;
}

if ($_SESSION['role'] == 'admin') {
    $stmt = $pdo->query(
        "SELECT br.request_id, u.name AS username, e.name AS equipment_name, br.quantity, br.date_requested, br.borrow_date, br.return_date, br.status
        FROM borrow_request br
        JOIN users u ON br.user_id = u.user_id
        JOIN equipment e ON br.equipment_id = e.equipment_id
        ORDER BY br.date_requested DESC"
    );
} else {
    $stmt = $pdo->prepare(
        "SELECT br.request_id, e.name AS equipment_name, br.quantity, br.date_requested, br.borrow_date, br.return_date, br.status
        FROM borrow_request br
        JOIN equipment e ON br.equipment_id = e.equipment_id
        WHERE br.user_id = ?
        ORDER BY br.date_requested DESC"
    );
    $stmt->execute([$_SESSION['user_id']]);
}
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include __DIR__ . '/../../includes/header.php'; ?>

                <div class="card mb-4">
                    <div class="card-body">
                        <h1 class="mt-4">Borrow Requests</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="../admin_dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">View Requests</li>
                        </ol>
                    </div>
                </div>

                <?php if(isset($_SESSION['message'])): ?>
                    <div class="alert alert-info"><?php echo htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?></div>
                <?php endif; ?>

                <div class="card mb-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Equipment</th>
                                        <th>Quantity</th>
                                        <th>Date Requested</th>
                                        <th>Borrow Date</th>
                                        <th>Return Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($requests as $r): ?>
                                    <tr>
                                        <td><?php if ($_SESSION['role'] == 'admin'): ?><?= htmlspecialchars($r['username'] ?? 'N/A') ?><?php else: ?>N/A<?php endif; ?></td>
                                        <td><?= htmlspecialchars($r['equipment_name']) ?></td>
                                        <td><?php if ($_SESSION['role'] == 'admin'): ?><?= htmlspecialchars($r['quantity'] ?? 'N/A') ?><?php else: ?>N/A<?php endif; ?></td>
                                        <td><?= htmlspecialchars($r['date_requested']) ?></td>
                                        <td><?= htmlspecialchars($r['borrow_date'] ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($r['return_date'] ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($r['status']) ?></td>
                                        <td>
                                            <?php if ($_SESSION['role'] == 'admin'): ?>
                                                <?php if ($r['status'] == 'pending'): ?>
                                                    <a href="approve_request.php?id=<?= $r['request_id'] ?>" class="btn btn-success btn-sm">Approve</a>
                                                    <a href="decline_request.php?id=<?= $r['request_id'] ?>" class="btn btn-danger btn-sm">Decline</a>
                                                <?php elseif ($r['status'] == 'approved'): ?>
                                                    <a href="return_request.php?id=<?= $r['request_id'] ?>" class="btn btn-info btn-sm">Return</a>
                                                <?php else: ?>
                                                    <em>No Action</em>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <em>No Action</em>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
