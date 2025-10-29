<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: ../dashboard.php");
    exit;
}
$breadcrumb = ['Dashboard' => '../admin_dashboard.php', 'Manage Equipments' => ''];

include('../../dbcon.php');
$stmt = $pdo->query("SELECT * FROM equipment ORDER BY equipment_id DESC");
$equipments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

                <div class="card mb-4">
                    <div class="card-body">
                        <h1 class="mt-4">Manage Equipments</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="../admin_dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Manage Equipments</li>
                        </ol>
                    </div>
                </div>

                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $_SESSION['message']; unset($_SESSION['message']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-table me-1"></i>
                            Equipment List
                            <a href="/lending_system/api/admin/add_equipment.php" class="btn btn-primary btn-sm float-end">Add Equipment</a>
                        </div>
                        <div class="card-body">
                            <table id="datatablesSimple" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Condition</th>
                                        <th>Quantity</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Condition</th>
                                        <th>Quantity</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                    <?php foreach ($equipments as $eq): ?>
                                    <tr>
                                        <td><?= $eq['equipment_id'] ?></td>
                                        <td><?= $eq['name'] ?></td>
                                        <td><?= $eq['condition'] ?></td>
                                        <td><?= $eq['quantity'] ?></td>
                                        <td><?= $eq['status'] ?></td>
                                        <td>
                                            <a href="/lending_system/api/admin/edit_equipment.php?id=<?= $eq['equipment_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="/lending_system/api/admin/delete_equipment.php?id=<?= $eq['equipment_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
    <?php include __DIR__ . '/../../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="/lending_system/js/datatables-simple-demo.js"></script>
