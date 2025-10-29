<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}
include('dbcon.php');
?>
<?php include 'includes/header.php'; ?>
                <!-- Welcome Card -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
                        <p>Borrower | <?php echo date('F j, Y'); ?></p>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="row mb-4">
                    <?php
                    // Total Borrowed Items
                    $stmt = $pdo->prepare("SELECT COUNT(*) as total_borrowed FROM borrow_request WHERE user_id = ? AND status = 'approved'");
                    $stmt->execute([$_SESSION['user_id']]);
                    $total_borrowed = $stmt->fetch(PDO::FETCH_ASSOC)['total_borrowed'];

                    // Pending Requests
                    $stmt = $pdo->prepare("SELECT COUNT(*) as pending FROM borrow_request WHERE user_id = ? AND status = 'pending'");
                    $stmt->execute([$_SESSION['user_id']]);
                    $pending = $stmt->fetch(PDO::FETCH_ASSOC)['pending'];

                    // Returned Items
                    $stmt = $pdo->prepare("SELECT COUNT(*) as returned FROM borrow_request WHERE user_id = ? AND status = 'returned'");
                    $stmt->execute([$_SESSION['user_id']]);
                    $returned = $stmt->fetch(PDO::FETCH_ASSOC)['returned'];

                    // Rejected Requests
                    $stmt = $pdo->prepare("SELECT COUNT(*) as rejected FROM borrow_request WHERE user_id = ? AND status = 'declined'");
                    $stmt->execute([$_SESSION['user_id']]);
                    $rejected = $stmt->fetch(PDO::FETCH_ASSOC)['rejected'];
                    ?>
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-primary text-white mb-4">
                            <div class="card-body">
                                <div class="text-center">
                                    <i class="fas fa-tools fa-2x"></i>
                                    <h4><?php echo $total_borrowed; ?></h4>
                                    <div>Total Borrowed Items</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-warning text-white mb-4">
                            <div class="card-body">
                                <div class="text-center">
                                    <i class="fas fa-clock fa-2x"></i>
                                    <h4><?php echo $pending; ?></h4>
                                    <div>Pending Requests</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-success text-white mb-4">
                            <div class="card-body">
                                <div class="text-center">
                                    <i class="fas fa-check fa-2x"></i>
                                    <h4><?php echo $returned; ?></h4>
                                    <div>Returned Items</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-danger text-white mb-4">
                            <div class="card-body">
                                <div class="text-center">
                                    <i class="fas fa-times fa-2x"></i>
                                    <h4><?php echo $rejected; ?></h4>
                                    <div>Rejected Requests</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-history me-1"></i> Recent Activity / My Recent Requests
                    </div>
                    <div class="card-body">
                        <?php
                        $stmt = $pdo->prepare("SELECT br.request_id, e.name AS equipment_name, br.date_requested, br.status FROM borrow_request br JOIN equipment e ON br.equipment_id = e.equipment_id WHERE br.user_id = ? ORDER BY br.date_requested DESC LIMIT 5");
                        $stmt->execute([$_SESSION['user_id']]);
                        $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        if (count($requests) > 0):
                        ?>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Equipment</th>
                                    <th>Date Requested</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($requests as $r): ?>
                                <tr>
                                    <td><?= htmlspecialchars($r['equipment_name']) ?></td>
                                    <td><?= htmlspecialchars($r['date_requested']) ?></td>
                                    <td><?= htmlspecialchars($r['status']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <a href="api/user/view_requests.php" class="btn btn-primary">View All Requests →</a>
                        <?php else: ?>
                        <p>No recent requests.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Available Equipment Preview -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-tools me-1"></i> Available Equipment Preview
                    </div>
                    <div class="card-body">
                        <?php
                        $stmt = $pdo->query("SELECT * FROM equipment WHERE quantity > 0 ORDER BY name ASC LIMIT 3");
                        $equipments = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        if (count($equipments) > 0):
                        ?>
                        <div class="row">
                            <?php foreach ($equipments as $e): ?>
                            <div class="col-md-4 mb-3">
                                <div class="card">
                                    <img src="images/<?= htmlspecialchars($e['image']) ?>" class="card-img-top" alt="Equipment Image" style="height: 150px; object-fit: cover;">
                                    <div class="card-body">
                                        <h5 class="card-title"><?= htmlspecialchars($e['name']) ?></h5>
                                        <p class="card-text">Condition: <?= htmlspecialchars($e['condition']) ?><br>Quantity: <?= htmlspecialchars($e['quantity']) ?></p>
                                        <form method="POST" action="/lending_system/api/user/submit_request.php">
                                            <input type="hidden" name="equipment_id" value="<?= $e['equipment_id'] ?>">
                                            <div class="mb-2">
                                                <label class="form-label small mb-1">Borrow Date</label>
                                                <input type="date" name="borrow_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small mb-1">Return Date</label>
                                                <input type="date" name="return_date" class="form-control" value="<?php echo date('Y-m-d', strtotime('+7 days')); ?>" required>
                                            </div>
                                            <input type="number" name="quantity" min="1" max="<?= $e['quantity'] ?>" required class="form-control mb-2">
                                            <button type="submit" class="btn btn-primary">Borrow</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <a href="api/user/view_equipment.php" class="btn btn-primary">View All Equipment →</a>
                        <?php else: ?>
                        <p>No equipment available.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Reminders / Notifications -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-bell me-1"></i> Reminders / Notifications
                    </div>
                    <div class="card-body">
                        <?php
                        // Placeholder for reminders, e.g., due dates
                        $reminders = []; // In a real app, query for due dates
                        if (empty($reminders)): ?>
                        <p>No current reminders.</p>
                        <?php else: ?>
                        <ul class="list-group">
                            <?php foreach ($reminders as $reminder): ?>
                            <li class="list-group-item"><?php echo htmlspecialchars($reminder); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>
                    </div>
                </div>
<?php include 'includes/footer.php'; ?>
