<?php
session_start();
require __DIR__ . '/../../dbcon.php';

$stmt = $pdo->query("SELECT * FROM equipment ORDER BY name ASC");
$equipments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// total equipment types (count of rows)
$total_count = count($equipments);
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

                <div class="card mb-4">
                    <div class="card-body">
                        <h1>Available Equipment</h1>
                    </div>
                </div>

                <div class="row">
                    <?php foreach ($equipments as $e): ?>
                    <?php
                    // Calculate borrowed quantity
                    $stmt_borrowed = $pdo->prepare("SELECT SUM(quantity) as borrowed FROM borrow_request WHERE equipment_id = ? AND status = 'approved'");
                    $stmt_borrowed->execute([$e['equipment_id']]);
                    $borrowed = $stmt_borrowed->fetch(PDO::FETCH_ASSOC)['borrowed'] ?? 0;
                    $remaining = $e['quantity'] - $borrowed;
                    ?>
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <img src="../../images/<?= htmlspecialchars($e['image']) ?>" class="card-img-top" alt="Equipment Image" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($e['name']) ?></h5>
                                <p class="card-text">Condition: <?= htmlspecialchars($e['condition']) ?><br>Original Quantity: <?= htmlspecialchars($e['quantity']) ?><br>Borrowed: <?= htmlspecialchars($borrowed) ?><br>Remaining: <?= htmlspecialchars($remaining) ?></p>
                                <?php if ($remaining > 0): ?>
                                <form method="POST" action="/lending_system/api/user/submit_request.php" class="d-inline-block">
                                    <input type="hidden" name="equipment_id" value="<?= $e['equipment_id'] ?>">
                                    <div class="mb-2">
                                        <label class="form-label small mb-1">Borrow Date</label>
                                        <input type="date" name="borrow_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small mb-1">Return Date</label>
                                        <input type="date" name="return_date" class="form-control" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
                                    </div>
                                    <input type="number" name="quantity" min="1" max="<?= $remaining ?>" required class="form-control mb-2">
                                    <button type="submit" class="btn btn-primary">Borrow</button>
                                </form>
                                <?php else: ?>
                                <span class="text-muted">Unavailable</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
