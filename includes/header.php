<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_logged_in = isset($_SESSION['user_id']);
$current_role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
$current_page = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Corp Employee Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #eeeeee;
            color: #111111;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        body > .container {
            flex: 1;
            width: 100%;
        }
        .navbar-ecorp {
            background-color: #000000;
        }
        .navbar-ecorp .navbar-brand,
        .navbar-ecorp .nav-link {
            color: #ffffff !important;
        }
        .navbar-ecorp .nav-link:hover {
            color: #999999 !important;
        }
        .navbar-ecorp .nav-link.active {
            text-decoration: underline;
            text-decoration-thickness: 2px;
            text-underline-offset: 6px;
        }
        .navbar-ecorp .nav-main {
            display: flex;
            justify-content: center;
            gap: 0.25rem;
            margin: 0 auto;
        }
        .navbar-ecorp .nav-logout {
            margin-left: auto;
        }
        .navbar-ecorp .container {
            align-items: flex-end;
        }
        .navbar-ecorp .navbar-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 4px;
            margin-right: auto;
            line-height: 1;
            padding-top: 0.75rem;
            padding-bottom: 0.5rem;
            min-height: 96px;
        }
        .brand-logo {
            width: clamp(56px, 6vw, 92px);
            height: auto;
            display: block;
            background: transparent;
            padding: 0;
            border-radius: 0;
            box-sizing: border-box;
        }
        .login-form-row {
            transform: translateY(40px);
        }
        @media (min-width: 992px) {
            .navbar-ecorp .container {
                position: relative;
            }
            .navbar-ecorp .navbar-collapse {
                position: relative;
                top: -35px;
            }
            .navbar-ecorp .announcement-side {
                white-space: nowrap;
            }
            .navbar-ecorp .logged-main .announcement-side {
                position: absolute;
                left: -300px;
                top: 0;
            }
            .navbar-ecorp .logged-main {
                position: absolute;
                left: calc(50% - 40px);
                transform: translateX(-50%);
                width: 500px;
            }
            .navbar-ecorp .public-main {
                margin-left: auto;
                margin-right: 0;
            }
        }
        @media (max-width: 991.98px) {
            .navbar-ecorp .navbar-brand {
                margin-right: 0;
                width: 100%;
                min-height: 78px;
            }
        }
        .card-ecorp {
            background-color: #ffffff;
            border: 1px solid #999999;
            border-radius: 8px;
        }
        .dashboard-summary {
            border-color: #b7b7b7;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }
        .dashboard-summary h3 {
            margin-bottom: 1rem;
            font-size: 1.6rem;
            font-weight: 700;
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 1px solid #999999;
            border-radius: 50%;
        }
        .btn-ecorp {
            background-color: #000000;
            color: #ffffff;
            border: 1px solid #000000;
            transition: transform 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }
        .btn-ecorp:hover {
            background-color: #333333;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.18);
        }
        .btn-ecorp-outline {
            background-color: #ffffff;
            color: #000000;
            border: 1px solid #000000;
            transition: transform 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }
        .btn-ecorp-outline:hover {
            background-color: #ffffff;
            box-shadow: inset 0 0 0 1px #000000;
            transform: translateY(-2px);
        }
        .table-ecorp {
            background-color: #ffffff;
        }
        .table-ecorp th {
            background-color: #333333;
            color: #ffffff;
        }
        .form-control, .form-select {
            background-color: #ffffff;
            border: 1px solid #999999;
            color: #111111;
        }
        .form-control:focus, .form-select:focus {
            border-color: #000000;
            box-shadow: none;
        }
        a {
            color: #111111;
        }
        .footer-ecorp {
            background-color: #000000;
            color: #ffffff;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-ecorp">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/ecorp/" aria-label="E-Corp Home">
            <img src="/ecorp/assets/ecorp.jpeg" alt="E-Corp" class="brand-logo" />
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <?php if ($is_logged_in): ?>
            <ul class="navbar-nav nav-main logged-main">
                <li class="nav-item announcement-side"><a class="nav-link <?php echo $current_page === ($current_role === 'admin' ? '/ecorp/admin-announcements' : '/ecorp/announcements') ? 'active' : ''; ?>" href="/ecorp/<?php echo $current_role === 'admin' ? 'admin-announcements' : 'announcements'; ?>">Pengumuman</a></li>
                <?php if ($current_role === 'admin'): ?>
                <li class="nav-item"><a class="nav-link <?php echo $current_page === '/ecorp/admin-dashboard' ? 'active' : ''; ?>" href="/ecorp/admin-dashboard">Admin Dashboard</a></li>
                <?php else: ?>
                <li class="nav-item"><a class="nav-link <?php echo $current_page === '/ecorp/dashboard' ? 'active' : ''; ?>" href="/ecorp/dashboard">Dashboard</a></li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link <?php echo $current_page === '/ecorp/profile' ? 'active' : ''; ?>" href="/ecorp/profile">Profile</a></li>
                <?php if ($current_role !== 'admin'): ?>
                <li class="nav-item"><a class="nav-link <?php echo $current_page === '/ecorp/documents' ? 'active' : ''; ?>" href="/ecorp/documents">Dokumen</a></li>
                <li class="nav-item"><a class="nav-link <?php echo $current_page === '/ecorp/payslip' ? 'active' : ''; ?>" href="/ecorp/payslip">Slip Gaji</a></li>
                <li class="nav-item"><a class="nav-link <?php echo $current_page === '/ecorp/change-request' ? 'active' : ''; ?>" href="/ecorp/change-request">Pengajuan</a></li>
                <?php endif; ?>
                <?php if ($current_role === 'admin'): ?>
                <li class="nav-item"><a class="nav-link <?php echo $current_page === '/ecorp/employees' || $current_page === '/ecorp/employees/' ? 'active' : ''; ?>" href="/ecorp/employees">Employees</a></li>
                <li class="nav-item"><a class="nav-link <?php echo $current_page === '/ecorp/upload' ? 'active' : ''; ?>" href="/ecorp/upload">Upload</a></li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav nav-logout">
                <li class="nav-item"><a class="nav-link" href="/ecorp/logout">Logout</a></li>
            </ul>
            <?php else: ?>
            <ul class="navbar-nav nav-main public-main">
                <li class="nav-item"><a class="nav-link <?php echo $current_page === '/ecorp/login' ? 'active' : ''; ?>" href="/ecorp/login">Login</a></li>
                <li class="nav-item"><a class="nav-link <?php echo $current_page === '/ecorp/register' ? 'active' : ''; ?>" href="/ecorp/register">Register</a></li>
            </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="container mt-4 mb-5">
