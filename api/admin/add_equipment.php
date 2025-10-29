<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: /lending_system/login.php");
    exit;
}

require __DIR__ . '/../../dbcon.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $condition = $_POST['condition'];
    $quantity = $_POST['quantity'];
    $status = $_POST['status'];
    $image = $_POST['image'];

    $stmt = $pdo->prepare("INSERT INTO equipment (name, `condition`, quantity, status, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $condition, $quantity, $status, $image]);

    $_SESSION['message'] = "Equipment added successfully!";
    header("Location: /lending_system/api/admin/manage_equipment.php");
    exit;
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

                <h1 class="mb-4">Add Equipment</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="/lending_system/admin_dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/lending_system/api/admin/manage_equipment.php">Manage Equipments</a></li>
                    <li class="breadcrumb-item active">Add Equipment</li>
                </ol>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-plus me-1"></i>
                        Add New Equipment
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="condition" class="form-label">Condition</label>
                                <select class="form-control" id="condition" name="condition" required>
                                    <option value="Good">Good</option>
                                    <option value="Damaged">Damaged</option>
                                    <option value="Under Maintenance">Under Maintenance</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="quantity" class="form-label">Quantity</label>
                                <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="Available">Available</option>
                                    <option value="Unavailable">Unavailable</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label">Image URL</label>
                                <input type="text" class="form-control" id="image" name="image" placeholder="e.g., images/equipment.jpg">
                            </div>
                            <button type="submit" class="btn btn-primary">Add Equipment</button>
                            <a href="/lending_system/api/admin/manage_equipment.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
