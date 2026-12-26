<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($pageTitle ?? 'Quản lý bán hàng') ?></title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

    <style>
        html,
        body {
            min-height: 100vh;
            margin: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            background-color: #f8fafc;
        }

        .admin-banner {
            background: linear-gradient(90deg, #1e293b 0%, #334155 100%) !important;
            color: #ffffff !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12) !important;
        }

        nav,
        .navbar,
        .navbar.bg-dark,
        .navbar.navbar-dark {
            background: linear-gradient(90deg, #0f172a 0%, #1e293b 100%) !important;
            border-bottom: 2px solid #38bdf8 !important;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.16) !important;
        }

        .navbar .nav-link,
        .navbar .navbar-brand,
        .navbar a {
            color: #f8fafc !important;
        }

        .navbar .nav-link:hover,
        .navbar .navbar-brand:hover {
            color: #7dd3fc !important;
        }

        .navbar .btn,
        .navbar .btn-outline-light {
            color: #f8fafc !important;
            border-color: rgba(125, 211, 252, 0.65) !important;
        }

        .navbar .btn:hover,
        .navbar .btn-outline-light:hover {
            background-color: #38bdf8 !important;
            border-color: #38bdf8 !important;
            color: #0f172a !important;
        }

        footer,
        footer.bg-dark,
        .footer {
            margin-top: auto !important;
            background: linear-gradient(90deg, #1e293b 0%, #334155 100%) !important;
            color: #e2e8f0 !important;
            border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

<div class="p-5 admin-banner text-white text-center">
    <h1>Hệ thống bán hàng trực tuyến thiết bị công nghệ</h1>
</div>