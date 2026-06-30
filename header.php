<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Lowongan Pekerjaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f5f7fa;
        }

        .navbar{
            box-shadow:0 2px 8px rgba(0,0,0,.15);
        }

        .content{
            margin-top:30px;
        }
    </style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">

        <a class="navbar-brand fw-bold" href="#">
            💼 Sistem Lowongan Pekerjaan
        </a>

        <ul class="navbar-nav ms-auto">

            <li class="nav-item">
                <a class="nav-link" href="../dashboard.php">Dashboard</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="../lowongan/index.php">Data Lowongan</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="../laporan/pdf.php">Laporan</a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-warning" href="../../logout.php">Logout</a>
            </li>

        </ul>

    </div>
</nav>

<div class="container content"></div>