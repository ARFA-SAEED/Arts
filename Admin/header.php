<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ARTS | Admin Panel</title>


    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
        }

        .wrapper {
            display: flex;

        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #222;
            color: white;
            overflow-y: auto;
            width: 250px;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar.collapsed {
            width: 70px;
        }

        .sidebar.collapsed .nav-link span,
        .sidebar.collapsed h4 {
            display: none;
        }

        .sidebar.collapsed img {
            display: none;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            color: #ccc;
            transition: 0.3s;
            border-radius: 5px;
        }

        .sidebar .nav-link:hover {
            background: #333;
            color: #fff;
        }

        .sidebar .nav-link i {
            font-size: 18px;
            margin-right: 10px;
            min-width: 20px;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
        }

        .sidebar.collapsed .nav-link i {
            margin-right: 0;
        }

        .nav-link.active {
            background: #444;
            color: #fff;
        }

        .sidebar.collapsed .nav-link.active {
            background: #444;
            color: #fff;
            justify-content: center;
        }

        .toggle-btn {
            background: transparent;
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
        }

        /* Tooltip on hover */
        .sidebar.collapsed .nav-link[title]:hover::after {
            content: attr(title);
            position: absolute;
            left: 75px;
            background: #333;
            color: #fff;
            padding: 3px 8px;
            border-radius: 4px;
            white-space: nowrap;
            font-size: 13px;
        }

        /* ✅ Content Area */
        .main-content {
            margin-left: 210px;
            /* matches sidebar width */
            padding: 20px;
            transition: all 0.3s ease;
        }

        /* When sidebar collapsed */
        .sidebar.collapsed~.main-content {
            margin-left: 10px;
        }

        /* Responsive for small screens */
        @media (max-width: 768px) {
            .sidebar {
                left: -250px;
                /* hidden */
            }

            .sidebar.collapsed {
                left: 0;
                /* visible */
                width: 250px;
            }

            .sidebar.collapsed~.main-content {
                margin-left: 0;
                /* full width */
            }
        }

        .wrapper {
            display: flex;

        }

        a {
            text-decoration: none;
        }

        a h4 {
            color: white;
        }

        .sidebar {
            width: 250px;
            background: #000;
            color: white;
            transition: width 0.3s ease;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;

        }

        .sidebar.collapsed {
            width: 70px;
        }

        .sidebar .sidebar-header {
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar .sidebar-header h4 {
            margin: 0;
            font-size: 1.25rem;
        }

        .sidebar .toggle-btn {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .sidebar.collapsed .sidebar-header {
            justify-content: center;
        }

        .sidebar.collapsed .sidebar-header h4 {
            display: none;
        }

        .sidebar .nav-link {
            color: white;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            transition: background 0.3s ease;
            white-space: nowrap;
        }

        .sidebar .nav-link i {
            margin-right: 12px;
            font-size: 1.2rem;
            min-width: 20px;
            text-align: center;
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.25);
        }

        .sidebar.collapsed .nav-link span {
            display: none;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
        }

        .sidebar.collapsed .nav-link[title]::after {
            content: attr(title);
            position: absolute;
            left: 70px;
            top: 50%;
            transform: translateY(-50%);
            background: #000;
            color: #fff;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
            z-index: 1000;
        }

        .sidebar.collapsed .nav-link:hover::after {
            opacity: 1;
        }

        .main {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .dashboard-header {
            background: #0d6efd;
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .card {
            border-radius: 12px;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .card h4 i {
            margin-right: 10px;
        }
    </style>
</head>

<body>
    <div class="wrapper">