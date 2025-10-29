require __DIR__ . '/../../dbcon.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $request_id = $_GET['id'];

    $stmt = $pdo->prepare("SELECT br.request_id, e.name AS equipment_name, br.quantity, br.date_requested, br.status
        FROM borrow_request br
        JOIN equipment e ON br.equipment_id = e.equipment_id
        WHERE br.user_id = ? AND br.request_id = ?");
    $stmt->execute([$user_id, $request_id]);
    $request = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<?php include __DIR__ . '/../../includes/header.php'; ?>

                <h1 class="mb-4">Check Borrow Request Status</h1>

                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="" class="row g-3 align-items-center">
                            <div class="col-auto">
                                <label class="col-form-label">Enter Request ID:</label>
                            </div>
                            <div class="col-auto">
                                <input type="number" name="id" required class="form-control">
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary">Check</button>
                            </div>
                        </form>

                        <?php if(isset($request) && $request): ?>
                            <hr>
                            <h5>Request Details:</h5>
                            <p><strong>Equipment:</strong> <?= htmlspecialchars($request['equipment_name']) ?></p>
                            <p><strong>Quantity:</strong> <?= htmlspecialchars($request['quantity']) ?></p>
                            <p><strong>Date Requested:</strong> <?= htmlspecialchars($request['date_requested']) ?></p>
                            <p><strong>Status:</strong> <?= htmlspecialchars($request['status']) ?></p>
                        <?php elseif(isset($_GET['id'])): ?>
                            <div class="alert alert-warning mt-3">No record found for that Request ID.</div>
                        <?php endif; ?>
                    </div>
                </div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
