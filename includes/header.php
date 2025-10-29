<?php
// Header include for authenticated pages
// Usage: include 'includes/header.php' from root pages,
// include '../includes/header.php' from files in /api/, and
// include '../../includes/header.php' from files in /api/admin/ or /api/user/.
// Expect db connection (dbcon.php) to be included by the caller before this include.
// Ensure a session exists so role-based sidebar links render correctly.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Lending System" />
    <meta name="author" content="" />
    <title>Lending System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="/lending_system/css/styles.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="/lending_system/dashboard.php">Lending System</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <div class="input-group">
                <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
            </div>
        </form>
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="/lending_system/logout.php">Logout</a></li>
                </ul>
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark bg-dark" id="sidenavAccordion" style="border-right: 1px solid #dee2e6;">
                <div class="sb-sidenav-menu">

                    <div class="nav">
                        <?php
                        $active_dashboard = '';
                        $active_manage = '';
                        $active_view = '';
                        $active_user_dashboard = '';
                        $active_view_equipment = '';
                        $active_view_requests = '';
                        $current_uri = $_SERVER['REQUEST_URI'];
                        if (strpos($current_uri, 'admin_dashboard.php') !== false) {
                            $active_dashboard = 'active';
                        } elseif (strpos($current_uri, 'manage_equipment.php') !== false) {
                            $active_manage = 'active';
                        } elseif (strpos($current_uri, 'borrow_equipments.php') !== false) {
                            $active_view = 'active';
                        } elseif (strpos($current_uri, 'user_dashboard.php') !== false) {
                            $active_user_dashboard = 'active';
                        } elseif (strpos($current_uri, 'view_equipment.php') !== false) {
                            $active_view_equipment = 'active';
                        } elseif (strpos($current_uri, 'view_requests.php') !== false) {
                            $active_view_requests = 'active';
                        }
                        ?>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                            <div class="sb-sidenav-menu-heading">Main</div>
                            <a class="nav-link <?php echo $active_dashboard; ?>" href="/lending_system/admin_dashboard.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>

                            <div class="sb-sidenav-menu-heading">Admin Actions</div>
                            <a class="nav-link <?php echo $active_manage; ?>" href="/lending_system/api/admin/manage_equipment.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-cogs"></i></div>
                                Manage Equipments
                            </a>
                            <a class="nav-link <?php echo $active_view; ?>" href="/lending_system/api/admin/borrow_equipments.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-list"></i></div>
                                View Requests
                            </a>
                        <?php else: ?>
                            <div class="sb-sidenav-menu-heading">Main</div>
                            <a class="nav-link <?php echo $active_user_dashboard; ?>" href="/lending_system/user_dashboard.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>

                            <div class="sb-sidenav-menu-heading">User Actions</div>
                            <a class="nav-link <?php echo $active_view_equipment; ?>" href="/lending_system/api/user/view_equipment.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tools"></i></div>
                                View Equipment
                            </a>
                            <a class="nav-link <?php echo $active_view_requests; ?>" href="/lending_system/api/user/view_requests.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-clipboard-list"></i></div>
                                My Requests
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as:</div>
                    <?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'Guest'; ?>
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main class="container-fluid px-4">
