<?php
// Compatibility shim: support old form action paths that point to /submit_request.php
// Simply include the canonical handler so POSTs are processed correctly.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/api/user/submit_request.php';
    exit;
}

// For GETs, redirect to the equipment list
header('Location: /lending_system/api/user/view_equipment.php');
exit;
