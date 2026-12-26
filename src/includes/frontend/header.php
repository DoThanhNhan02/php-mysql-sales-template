<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= htmlspecialchars($pageTitle ?? 'Sales Management') ?>
    </title>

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
        }

        body > main {
            flex: 1 0 auto;
        }

        body > footer {
            margin-top: auto !important;
        }

        /* Navbar: xanh ngọc dịu mắt, dễ nhìn */
        nav,
        .navbar,
        .navbar.bg-dark,
        .navbar.navbar-dark {
            background: linear-gradient(90deg, #1b7f79 0%, #2a9d8f 100%) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.16) !important;
            box-shadow: 0 2px 8px rgba(27, 127, 121, 0.12) !important;
        }

        .navbar .nav-link,
        .navbar .navbar-brand,
        .navbar a {
            color: #ffffff !important;
        }

        .navbar .btn,
        .navbar .btn-outline-light {
            color: #ffffff !important;
            border-color: rgba(255, 255, 255, 0.72) !important;
        }

        .navbar .btn:hover,
        .navbar .btn-outline-light:hover {
            background-color: #ffffff !important;
            color: #1b7f79 !important;
        }

        /* Footer: đồng bộ gradient xanh ngọc với header */
        footer,
        footer.bg-dark,
        .footer {
            background: linear-gradient(90deg, #1b7f79 0%, #2a9d8f 100%) !important;
            color: #ffffff !important;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">