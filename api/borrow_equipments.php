<?php
// Compatibility wrapper: some pages post to ../borrow_equipments.php or /lending_system/api/borrow_equipments.php
// If this is a POST from a user, forward to the user submit handler so data is processed.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Include the user submit handler which expects to be under api/user/submit_request.php
    // Using a direct include preserves POST data.
    require __DIR__ . '/user/submit_request.php';
    exit;
}

// For GET requests, redirect admins/users to the admin view by default
header('Location: /lending_system/api/admin/borrow_equipments.php');
exit;
