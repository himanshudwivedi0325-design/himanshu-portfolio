<?php
/**
 * Admin Layout Header (admin/admin-header.php)
 * Provides navigation and UI styling for the admin dashboard.
 */
require_once 'auth.php';
check_auth();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Himanshu Dwivedi</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #050806;
            --bg-card: #08110e;
            --green: #8cff00;
            --cyan: #19f4ff;
            --text: #eef7ef;
            --border: rgba(255, 255, 255, 0.08);
            --sidebar-w: 260px;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Sidebar styling */
        .sidebar {
            width: var(--sidebar-w);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--bg-card);
            border-right: 1px solid var(--border);
            padding-top: 1.5rem;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 0 1.5rem 1.5rem 1.5rem;
            border-bottom: 1px solid var(--border);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-brand .logo-mark {
            background: linear-gradient(135deg, var(--green), var(--cyan));
            color: #000;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 1.1rem;
        }

        .sidebar-brand span {
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--text);
        }

        .nav-link {
            color: #a7b8ad;
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--cyan);
            background-color: rgba(25, 244, 255, 0.04);
        }

        .nav-link i {
            width: 20px;
            text-align: center;
        }

        /* Main Content Wrapper */
        .main-content {
            margin-left: var(--sidebar-w);
            padding: 2.5rem;
            min-height: 100vh;
        }

        /* Card and styling */
        .dashboard-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-control, .form-select {
            background-color: rgba(255,255,255,0.03);
            border: 1px solid var(--border);
            color: var(--text);
        }

        .form-control:focus, .form-select:focus {
            background-color: rgba(255,255,255,0.05);
            border-color: var(--cyan);
            color: var(--text);
            box-shadow: 0 0 8px rgba(25, 244, 255, 0.2);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--green), var(--cyan));
            border: 0;
            color: #000;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(25, 244, 255, 0.3);
            background: linear-gradient(135deg, var(--green), var(--cyan));
            color: #000;
        }

        .btn-outline-danger {
            color: #ff5f6d;
            border-color: rgba(255, 95, 109, 0.3);
        }

        .btn-outline-danger:hover {
            background-color: #ff5f6d;
            border-color: #ff5f6d;
            color: #fff;
        }

        .table {
            color: var(--text);
            border-color: var(--border);
        }

        .table th {
            font-weight: 600;
            color: var(--cyan);
        }

        /* Page title */
        .page-header {
            border-bottom: 1px solid var(--border);
            padding-bottom: 1rem;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="logo-mark">HD</span>
            <span>Control Room</span>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="dashboard.php" id="link-dashboard"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
            <a class="nav-link" href="manage-hero.php" id="link-hero"><i class="fa-solid fa-home"></i> Manage Hero</a>
            <a class="nav-link" href="manage-about.php" id="link-about"><i class="fa-solid fa-user"></i> Manage About</a>
            <a class="nav-link" href="manage-skills.php" id="link-skills"><i class="fa-solid fa-screwdriver-wrench"></i> Manage Skills</a>
            <a class="nav-link" href="manage-projects.php" id="link-projects"><i class="fa-solid fa-laptop-code"></i> Manage Projects</a>
            <a class="nav-link" href="manage-resume.php" id="link-resume"><i class="fa-solid fa-file-pdf"></i> Manage Resume</a>
            <a class="nav-link" href="manage-messages.php" id="link-messages"><i class="fa-solid fa-envelope"></i> View Messages</a>
            <hr style="border-color: var(--border); margin: 1rem 0;">
            <a class="nav-link text-danger" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Sign Out</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
