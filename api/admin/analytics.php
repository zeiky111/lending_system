<?php
session_start();
require __DIR__ . '/../../dbcon.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// 1️⃣ Borrow Frequency by Equipment (Bar Chart)
$stmt = $pdo->query("
    SELECT e.name, COUNT(br.equipment_id) AS borrow_count 
    FROM equipment e 
    LEFT JOIN borrow_request br ON e.id = br.equipment_id 
    GROUP BY e.id, e.name 
    ORDER BY borrow_count DESC
");
$equipmentNames = [];
$borrowCounts = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $equipmentNames[] = $row['name'];
    $borrowCounts[] = $row['borrow_count'];
}

// 2️⃣ Borrow Requests per Month (Line Chart)
$months = [];
$requestCounts = [];
for ($i = 5; $i >= 0; $i--) {
    $start = date('Y-m-01', strtotime("-$i months"));
    $end = date('Y-m-t', strtotime("-$i months"));
    $monthLabel = date('M Y', strtotime($start));

    $stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM borrow_request WHERE date_requested BETWEEN ? AND ?");
    $stmt->execute([$start, $end]);
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $months[] = $monthLabel;
    $requestCounts[] = $total;
}

// 3️⃣ Equipment Condition Overview (Pie Chart)
$conditions = ['Good', 'Damaged', 'Under Maintenance'];
$conditionCounts = [];
foreach ($conditions as $condition) {
    $stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM equipment WHERE `condition` = ?");
    $stmt->execute([$condition]);
    $conditionCounts[] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

// 4️⃣ Pending vs Approved Requests (Doughnut Chart)
$statuses = ['pending', 'approved'];
$statusCounts = [];
foreach ($statuses as $status) {
    $stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM borrow_request WHERE status = ?");
    $stmt->execute([$status]);
    $statusCounts[] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

                <h2 class="mb-4 text-center">📊 Analytics Dashboard</h2>

                <div class="row">
                    <!-- 1️⃣ Borrow Frequency by Equipment -->
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-chart-bar me-1"></i> Borrow Frequency by Equipment
                            </div>
                            <div class="card-body">
                                <canvas id="borrowFrequencyChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- 2️⃣ Borrow Requests per Month -->
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-info text-white">
                                <i class="fas fa-chart-line me-1"></i> Borrow Requests per Month
                            </div>
                            <div class="card-body">
                                <canvas id="borrowRequestsPerMonthChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- 3️⃣ Equipment Condition Overview -->
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-chart-pie me-1"></i> Equipment Condition Overview
                            </div>
                            <div class="card-body">
                                <canvas id="equipmentConditionChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- 4️⃣ Pending vs Approved Requests -->
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-warning text-dark">
                                <i class="fas fa-chart-doughnut me-1"></i> Pending vs Approved Requests
                            </div>
                            <div class="card-body">
                                <canvas id="pendingApprovedChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

    <!-- Charts JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://kit.fontawesome.com/a2e0f1c6a6.js" crossorigin="anonymous"></script>
    <script>
        // 1️⃣ Borrow Frequency by Equipment (Bar)
        new Chart(document.getElementById('borrowFrequencyChart'), {
            type: 'bar',
            data: {
                labels: <?= json_encode($equipmentNames) ?>,
                datasets: [{
                    label: 'Borrow Count',
                    data: <?= json_encode($borrowCounts) ?>,
                    backgroundColor: '#007bff'
                }]
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: true } }
            }
        });

        // 2️⃣ Borrow Requests per Month (Line)
        new Chart(document.getElementById('borrowRequestsPerMonthChart'), {
            type: 'line',
            data: {
                labels: <?= json_encode($months) ?>,
                datasets: [{
                    label: 'Requests',
                    data: <?= json_encode($requestCounts) ?>,
                    borderColor: '#17a2b8',
                    backgroundColor: 'rgba(23,162,184,0.2)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true } } }
        });

        // 3️⃣ Equipment Condition Overview (Pie)
        new Chart(document.getElementById('equipmentConditionChart'), {
            type: 'pie',
            data: {
                labels: <?= json_encode($conditions) ?>,
                datasets: [{
                    data: <?= json_encode($conditionCounts) ?>,
                    backgroundColor: ['#28a745', '#dc3545', '#ffc107']
                }]
            },
            options: { responsive: true }
        });

        // 4️⃣ Pending vs Approved Requests (Doughnut)
        new Chart(document.getElementById('pendingApprovedChart'), {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($statuses) ?>,
                datasets: [{
                    data: <?= json_encode($statusCounts) ?>,
                    backgroundColor: ['#ffc107', '#28a745']
                }]
            },
            options: { responsive: true }
        });
    </script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>


