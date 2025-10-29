boarddashuser <?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
include('dbcon.php');
?>
<?php include 'includes/header.php'; ?>
                <div class="card mb-4">
                    <div class="card-body">
                        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
                    </div>
                </div>

              <!-- Stats Cards -->
                <div class="row">
                    <!-- Total Equipments -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-primary text-white mb-4">
                            <div class="card-body">
                                <h5>Total Equipments</h5>
                                <h2>
                                    <?php
                                    $stmt = $pdo->query("SELECT COUNT(*) as total FROM equipment");
                                    echo $stmt->fetch(PDO::FETCH_ASSOC)['total'];
                                    ?>
                                </h2>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="#" data-bs-toggle="modal" data-bs-target="#equipmentsModal">View Details</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Requests -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-warning text-white mb-4">
                            <div class="card-body">
                                <h5>Pending Requests</h5>
                                <h2>
                                    <?php
                                    $stmt = $pdo->query("SELECT COUNT(*) as total FROM borrow_request WHERE status = 'pending'");
                                    echo $stmt->fetch(PDO::FETCH_ASSOC)['total'];
                                    ?>
                                </h2>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="#" data-bs-toggle="modal" data-bs-target="#pendingModal">View Details</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>

                    <!-- Approved Requests -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-success text-white mb-4">
                            <div class="card-body">
                                <h5>Approved Requests</h5>
                                <h2>
                                    <?php
                                    $stmt = $pdo->query("SELECT COUNT(*) as total FROM borrow_request WHERE status = 'approved'");
                                    echo $stmt->fetch(PDO::FETCH_ASSOC)['total'];
                                    ?>
                                </h2>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="#" data-bs-toggle="modal" data-bs-target="#approvedModal">View Details</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>

                    <!-- Declined Requests -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-danger text-white mb-4">
                            <div class="card-body">
                                <h5>Declined Requests</h5>
                                <h2>
                                    <?php
                                    $stmt = $pdo->query("SELECT COUNT(*) as total FROM borrow_request WHERE status = 'declined'");
                                    echo $stmt->fetch(PDO::FETCH_ASSOC)['total'];
                                    ?>
                                </h2>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="#" data-bs-toggle="modal" data-bs-target="#declinedModal">View Details</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                </div>

<!-- ====== SIMPLE MODALS ====== -->

<!-- Pending Modal -->
<div class="modal fade" id="pendingModal" tabindex="-1" aria-labelledby="pendingModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title" id="pendingModalLabel">Pending Requests</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php
        $stmt = $pdo->query("SELECT br.request_id, u.name AS user_name, e.name AS equipment_name, br.quantity, br.date_requested
                             FROM borrow_request br
                             JOIN users u ON br.user_id = u.user_id
                             JOIN equipment e ON br.equipment_id = e.equipment_id
                             WHERE br.status = 'pending'
                             ORDER BY br.date_requested DESC");
        $pending_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (count($pending_requests) > 0) {
            echo '<table class="table table-striped">';
            echo '<thead><tr><th>User</th><th>Equipment</th><th>Quantity</th><th>Date Requested</th></tr></thead>';
            echo '<tbody>';
            foreach ($pending_requests as $request) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($request['user_name']) . '</td>';
                echo '<td>' . htmlspecialchars($request['equipment_name']) . '</td>';
                echo '<td>' . htmlspecialchars($request['quantity']) . '</td>';
                echo '<td>' . htmlspecialchars($request['date_requested']) . '</td>';
                echo '</tr>';
            }
            echo '</tbody></table>';
        } else {
            echo '<p>No pending requests.</p>';
        }
        ?>
      </div>
    </div>
  </div>
</div>

<!-- Approved Modal -->
<div class="modal fade" id="approvedModal" tabindex="-1" aria-labelledby="approvedModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="approvedModalLabel">Approved Requests</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php
        $stmt = $pdo->query("SELECT br.request_id, u.name AS user_name, e.name AS equipment_name, br.quantity, br.date_requested
                             FROM borrow_request br
                             JOIN users u ON br.user_id = u.user_id
                             JOIN equipment e ON br.equipment_id = e.equipment_id
                             WHERE br.status = 'approved'
                             ORDER BY br.date_requested DESC");
        $approved_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (count($approved_requests) > 0) {
            echo '<table class="table table-striped">';
            echo '<thead><tr><th>User</th><th>Equipment</th><th>Quantity</th><th>Date Requested</th><th>Actions</th></tr></thead>';
            echo '<tbody>';
            foreach ($approved_requests as $request) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($request['user_name']) . '</td>';
                echo '<td>' . htmlspecialchars($request['equipment_name']) . '</td>';
                echo '<td>' . htmlspecialchars($request['quantity']) . '</td>';
                echo '<td>' . htmlspecialchars($request['date_requested']) . '</td>';
                echo '<td>';
                echo '<button class="btn btn-info btn-sm" onclick="returnRequest(' . $request['request_id'] . ')">Return</button>';
                echo '</td>';
                echo '</tr>';
            }
            echo '</tbody></table>';
        } else {
            echo '<p>No approved requests.</p>';
        }
        ?>
      </div>
    </div>
  </div>
</div>

<!-- Declined Modal -->
<div class="modal fade" id="declinedModal" tabindex="-1" aria-labelledby="declinedModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="declinedModalLabel">Declined Requests</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php
        $stmt = $pdo->query("SELECT br.request_id, u.name AS user_name, e.name AS equipment_name, br.quantity, br.date_requested 
                             FROM borrow_request br 
                             JOIN users u ON br.user_id = u.user_id 
                             JOIN equipment e ON br.equipment_id = e.equipment_id 
                             WHERE br.status = 'declined' 
                             ORDER BY br.date_requested DESC");
        $declined_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (count($declined_requests) > 0) {
            echo '<table class="table table-striped">';
            echo '<thead><tr><th>User</th><th>Equipment</th><th>Quantity</th><th>Date Requested</th></tr></thead>';
            echo '<tbody>';
            foreach ($declined_requests as $request) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($request['user_name']) . '</td>';
                echo '<td>' . htmlspecialchars($request['equipment_name']) . '</td>';
                echo '<td>' . htmlspecialchars($request['quantity']) . '</td>';
                echo '<td>' . htmlspecialchars($request['date_requested']) . '</td>';
                echo '</tr>';
            }
            echo '</tbody></table>';
        } else {
            echo '<p>No declined requests.</p>';
        }
        ?>
      </div>
    </div>
  </div>
</div>



<!-- Equipments Modal -->
<div class="modal fade" id="equipmentsModal" tabindex="-1" aria-labelledby="equipmentsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="equipmentsModalLabel">All Equipments</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php
        $stmt = $pdo->query("SELECT e.name, e.quantity, e.`condition`,
                            COALESCE(SUM(br.quantity), 0) AS borrowed,
                            (e.quantity - COALESCE(SUM(br.quantity), 0)) AS remaining
                            FROM equipment e
                            LEFT JOIN borrow_request br
                            ON e.equipment_id = br.equipment_id
                            AND br.status = 'approved'
                            GROUP BY e.equipment_id, e.name, e.quantity, e.`condition`
                            ORDER BY e.name ASC");
        $equipments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (count($equipments) > 0) {
            echo '<table class="table table-striped">';
            echo '<thead><tr><th>Name</th><th>Condition</th><th>Total Quantity</th><th>Borrowed</th><th>Remaining</th></tr></thead>';
            echo '<tbody>';
            foreach ($equipments as $equipment) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($equipment['name']) . '</td>';
                echo '<td>' . htmlspecialchars($equipment['condition']) . '</td>';
                echo '<td>' . htmlspecialchars($equipment['quantity']) . '</td>';
                echo '<td>' . htmlspecialchars($equipment['borrowed']) . '</td>';
                echo '<td>' . htmlspecialchars($equipment['remaining']) . '</td>';
                echo '</tr>';
            }
            echo '</tbody>';
            echo '<tfoot>';
            echo '<tr class="table-primary fw-bold">';
            echo '<td colspan="5">Total Equipments: ' . count($equipments) . '</td>';
            echo '</tr>';
            echo '</tfoot>';
            echo '</table>';
        } else {
            echo '<p>No equipments available.</p>';
        }
        ?>
      </div>
    </div>
  </div>
</div>


                <!-- Visual Analytics Section -->
                <div class="row">
                    <!-- Borrow Frequency by Equipment -->
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-chart-bar me-1"></i> Borrow Frequency by Equipment
                            </div>
                            <div class="card-body">
                                <div id="borrowFrequencyChart" style="width: 100%; height: 300px;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Borrow Requests per Month -->
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-info text-white">
                                <i class="fas fa-chart-line me-1"></i> Borrow Requests per Month
                            </div>
                            <div class="card-body">
                                <div id="borrowRequestsPerMonthChart" style="width: 100%; height: 300px;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Equipment Condition Overview -->
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-chart-pie me-1"></i> Equipment Condition Overview
                            </div>
                            <div class="card-body">
                                <div id="equipmentConditionChart" style="width: 100%; height: 300px;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Pending vs Approved Requests -->
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-warning text-dark">
                                <i class="fas fa-chart-doughnut me-1"></i> Pending vs Approved Requests
                            </div>
                            <div class="card-body">
                                <div id="pendingApprovedChart" style="width: 100%; height: 300px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script type="text/javascript">
        google.charts.load('current', {'packages':['corechart']});
        google.charts.setOnLoadCallback(drawCharts);

        function approveRequest(requestId) {
            if (confirm('Are you sure you want to approve this request?')) {
                fetch('api/admin/approve_request.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'request_id=' + requestId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Request approved successfully!');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while approving the request.');
                });
            }
        }

        function declineRequest(requestId) {
            if (confirm('Are you sure you want to decline this request?')) {
                fetch('api/admin/decline_request.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'request_id=' + requestId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Request declined successfully!');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while declining the request.');
                });
            }
        }

        function returnRequest(requestId) {
            if (confirm('Are you sure you want to mark this request as returned?')) {
                fetch('api/admin/return_request.php?id=' + requestId, {
                    method: 'GET'
                })
                .then(response => {
                    if (response.ok) {
                        alert('Request returned successfully!');
                        location.reload();
                    } else {
                        alert('Error: Unable to return request.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while returning the request.');
                });
            }
        }

        function drawCharts() {
            // Borrow Frequency by Equipment (Bar)
            var data1 = google.visualization.arrayToDataTable([
                ['Equipment', 'Borrow Count'],
                <?php
                $stmt = $pdo->query("SELECT e.name, COUNT(br.equipment_id) AS borrow_count FROM equipment e LEFT JOIN borrow_request br ON e.equipment_id = br.equipment_id GROUP BY e.equipment_id, e.name ORDER BY borrow_count DESC LIMIT 10");
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "['" . addslashes($row['name']) . "', " . $row['borrow_count'] . "],";
                }
                ?>
            ]);
            var options1 = {title: 'Borrow Frequency by Equipment', chartArea: {width: '50%'}, hAxis: {title: 'Borrow Count', minValue: 0}, vAxis: {title: 'Equipment'}};
            var chart1 = new google.visualization.BarChart(document.getElementById('borrowFrequencyChart'));
            chart1.draw(data1, options1);

            // Borrow Requests per Month (Line)
            var data2 = google.visualization.arrayToDataTable([
                ['Month', 'Requests'],
                <?php
                for ($i = 5; $i >= 0; $i--) {
                    $start = date('Y-m-01', strtotime("-$i months"));
                    $end = date('Y-m-t', strtotime("-$i months"));
                    $monthLabel = date('M Y', strtotime($start));
                    $stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM borrow_request WHERE date_requested BETWEEN ? AND ?");
                    $stmt->execute([$start, $end]);
                    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
                    echo "['$monthLabel', $total],";
                }
                ?>
            ]);
            var options2 = {title: 'Borrow Requests per Month', curveType: 'function', legend: { position: 'bottom' }};
            var chart2 = new google.visualization.LineChart(document.getElementById('borrowRequestsPerMonthChart'));
            chart2.draw(data2, options2);

            // Equipment Condition Overview (Pie)
            var data3 = google.visualization.arrayToDataTable([
                ['Condition', 'Count'],
                <?php
                $conditions = ['Good', 'Damaged', 'Under Maintenance'];
                foreach ($conditions as $condition) {
                    $stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM equipment WHERE `condition` = ?");
                    $stmt->execute([$condition]);
                    $count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
                    echo "['$condition', $count],";
                }
                ?>
            ]);
            var options3 = {title: 'Equipment Condition Overview'};
            var chart3 = new google.visualization.PieChart(document.getElementById('equipmentConditionChart'));
            chart3.draw(data3, options3);

            // Pending vs Approved Requests (Doughnut)
            var data4 = google.visualization.arrayToDataTable([
                ['Status', 'Count'],
                <?php
                $statuses = ['pending', 'approved'];
                foreach ($statuses as $status) {
                    $stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM borrow_request WHERE status = ?");
                    $stmt->execute([$status]);
                    $count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
                    echo "['" . ucfirst($status) . "', $count],";
                }
                ?>
            ]);
            var options4 = {title: 'Pending vs Approved Requests', pieHole: 0.4};
            var chart4 = new google.visualization.PieChart(document.getElementById('pendingApprovedChart'));
            chart4.draw(data4, options4);
        }
    </script>
