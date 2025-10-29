<?php
session_start();
include('dbcon.php');

if (isset($_POST['signup'])) {
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $last_name = $_POST['last_name'];
    $name = trim($first_name . ' ' . $middle_name . ' ' . $last_name);
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $selectedRole = $_POST['role'];

    // Default role is user unless admin code is valid
    $role = 'user';

    // Optional admin code check
    if ($selectedRole === 'admin') {
        $adminCode = $_POST['admin_code'];
        $validAdminCode = "LABADMIN2025"; // ✅ Change this to your secret code

        if ($adminCode === $validAdminCode) {
            $role = 'admin';
        } else {
            $error = "Invalid admin code! Please try again.";
        }
    }

    // Only proceed if there's no error yet
    if (!isset($error)) {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = "Email already exists!";
        } else {
            // Insert new user
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$name, $email, $password, $role])) {
                $success = "Account created successfully! Please login.";
            } else {
                $error = "Failed to create account!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css.css">
    <script>
        // Toggle admin code field visibility
        function toggleAdminCode() {
            const roleSelect = document.getElementById("role");
            const adminCodeDiv = document.getElementById("adminCodeDiv");
            if (roleSelect.value === "admin") {
                adminCodeDiv.style.display = "block";
            } else {
                adminCodeDiv.style.display = "none";
            }
        }
    </script>
</head>
<body>
    <div class="signup-container">
        <h2>Sign Up</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
        
        <form method="POST">
            <label>First Name:</label>
            <input type="text" name="first_name" required>

            <label>Middle Name:</label>
            <input type="text" name="middle_name">

            <label>Last Name:</label>
            <input type="text" name="last_name" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label>Role:</label>
            <select name="role" id="role" onchange="toggleAdminCode()" required>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>

            <!-- Hidden by default -->
            <div id="adminCodeDiv" style="display:none;">
                <label>Admin Code:</label>
                <input type="text" name="admin_code" placeholder="Enter admin code">
            </div>

            <button type="submit" name="signup">Sign Up</button>
        </form>

        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>
