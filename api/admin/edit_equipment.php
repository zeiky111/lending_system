<?php
$session_start_code = '';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../dashboard.php");
    exit;
}

require __DIR__ . '/../../dbcon.php';
$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM equipment WHERE equipment_id = ?");
$stmt->execute([$id]);
$equipment = $stmt->fetch(PDO::FETCH_ASSOC);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $condition = $_POST['condition'];
    $quantity = $_POST['quantity'];
    $status = $_POST['status'];

    $update = $pdo->prepare("UPDATE equipment SET name=?, `condition`=?, quantity=?, status=? WHERE equipment_id=?");
    $update->execute([$name, $condition, $quantity, $status, $id]);

    $_SESSION['message'] = "Equipment updated successfully!";
    header("Location: /lending_system/api/admin/manage_equipment.php");
    exit;
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

                    <h1 class="mt-4">Edit Equipment</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="/lending_system/admin_dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="/lending_system/api/admin/manage_equipment.php">Manage Equipments</a></li>
                        <li class="breadcrumb-item active">Edit Equipment</li>
                    </ol>

                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-edit me-1"></i>
                            Edit Equipment
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?= $equipment['name'] ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="condition" class="form-label">Condition</label>
                                    <select class="form-control" id="condition" name="condition" required>
                                        <option value="Good" <?= $equipment['condition'] == 'Good' ? 'selected' : '' ?>>Good</option>
                                        <option value="Damaged" <?= $equipment['condition'] == 'Damaged' ? 'selected' : '' ?>>Damaged</option>
                                        <option value="Under Maintenance" <?= $equipment['condition'] == 'Under Maintenance' ? 'selected' : '' ?>>Under Maintenance</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="quantity" class="form-label">Quantity</label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" value="<?= $equipment['quantity'] ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="Available" <?= $equipment['status'] == 'Available' ? 'selected' : '' ?>>Available</option>
                                        <option value="Unavailable" <?= $equipment['status'] == 'Unavailable' ? 'selected' : '' ?>>Unavailable</option>
                                    </select>
                                </div>
                                <button type="submit" name="update" class="btn btn-primary">Update Equipment</button>
                                <a href="/lending_system/api/admin/manage_equipment.php" class="btn btn-secondary">Cancel</a>
                            </form>
                        </div>
                    </div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
