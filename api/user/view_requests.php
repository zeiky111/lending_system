<?php
session_start();
require __DIR__ . '/../../dbcon.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user's borrow requests
$stmt = $pdo->prepare(
    "SELECT
        br.request_id,
        e.name AS equipment_name,
        br.quantity,
        br.date_requested,
        br.borrow_date,
        br.return_date,
        br.status
    FROM borrow_request AS br
    JOIN equipment AS e ON br.equipment_id = e.equipment_id
    WHERE br.user_id = ?
    ORDER BY br.date_requested DESC"
);
$stmt->execute([$user_id]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

                <h1 class="mb-4">My Borrow Requests</h1>

                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-info"><?= htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?></div>
                <?php endif; ?>

                <div class="card mb-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Equipment</th>
                                        <th>Quantity</th>
                                        <th>Date Requested</th>
                                        <th>Borrow Date</th>
                                        <th>Return Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($requests) > 0): ?>
                                        <?php foreach ($requests as $r): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($r['equipment_name']) ?></td>
                                                    <td><?= htmlspecialchars($r['quantity']) ?></td>
                                                    <td><?= htmlspecialchars($r['date_requested']) ?></td>
                                                    <td><?php
                                                        $bd = $r['borrow_date'] ?? null;
                                                        if (!$bd || $bd === '0000-00-00 00:00:00') {
                                                            // fallback: use date_requested as borrow date
                                                            $dq = $r['date_requested'] ?? null;
                                                            if ($dq) {
                                                                echo htmlspecialchars(date('M j, Y', strtotime($dq)));
                                                            } else {
                                                                echo '—';
                                                            }
                                                        } else {
                                                            echo htmlspecialchars(date('M j, Y', strtotime($bd)));
                                                        }
                                                    ?></td>
                                                    <td><?php
                                                        $rd = $r['return_date'] ?? null;
                                                        if (!$rd || $rd === '0000-00-00 00:00:00') {
                                                            // fallback: if borrow_date present use borrow_date +7 days, otherwise date_requested +7
                                                            $base = null;
                                                            if (!empty($r['borrow_date']) && $r['borrow_date'] !== '0000-00-00 00:00:00') {
                                                                $base = $r['borrow_date'];
                                                            } elseif (!empty($r['date_requested'])) {
                                                                $base = $r['date_requested'];
                                                            }
                                                            if ($base) {
                                                                $returnFallback = date('M j, Y', strtotime('+7 days', strtotime($base)));
                                                                echo htmlspecialchars($returnFallback);
                                                            } else {
                                                                echo '—';
                                                            }
                                                        } else {
                                                            echo htmlspecialchars(date('M j, Y', strtotime($rd)));
                                                        }
                                                    ?></td>
                                                    <td><?= htmlspecialchars($r['status']) ?></td>
                                                </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6">No borrow requests at the moment.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
