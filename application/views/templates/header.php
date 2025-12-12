<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) && $title ? $title : 'Andon System'; ?></title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon.png?v=2'); ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">

    <style>
        body {
            background-color: #f4f7f6;
        }
        .navbar-logo-aoi {
            height: 30px;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-dark fixed-top shadow-sm" style="background-color: #004274;">
        <div class="container-fluid">
            <div class="d-flex align-items-center gap-3">
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <a href="<?= base_url(); ?>">
                    <img src="<?= base_url('assets/img/logo-aoi.png'); ?>" alt="logo-aoi" class="navbar-logo-aoi">
                </a>
            </div>

            <div class="d-flex align-items-center gap-3">
            </div>

            <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar" aria-labelledby="offcanvasDarkNavbarLabel" style="background-color: #004274 !important;">
                <div class="offcanvas-header">
                    <a href="<?= base_url(); ?>">
                        <img src="<?= base_url('assets/img/logo-aoi.png'); ?>" alt="logo-aoi" class="navbar-logo-aoi">
                    </a>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>

                <div class="offcanvas-body">
                    <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                        <li class="nav-item"><a class="nav-link" href="<?= site_url('andon'); ?>">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= site_url('user/index'); ?>">User</a></li>
                        <!-- <li class="nav-item"><a class="nav-link" href="<?= site_url('sewing'); ?>">Sewing</a></li> -->
                        <!-- <li class="nav-item"><a class="nav-link" href="<?= site_url('ppa'); ?>">PPA</a></li> -->
                         <li class="nav-item"><a class="nav-link" href="<?= site_url('line'); ?>">Line Setting</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= site_url('andon/reports'); ?>">Laporan</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <main>