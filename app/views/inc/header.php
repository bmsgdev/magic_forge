<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>
    <!-- Bootstrap 5 CSS (Local) -->
    <link href="<?php echo BASE_URL; ?>/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons (Local) -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/bootstrap-icons.min.css">
    <!-- Custom Style -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
    <style>
        :root {
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --background: #f8fafc;
            --sidebar-width: 260px;
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        body {
            background-color: var(--background);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }
        /* Style Side Menu */
        <?php 
        $showAppNav = (!AUTH_REQUIRED || isLoggedIn());
        $showTools = (SHOW_DOCS || ENABLE_WEB_FORGE);
        // Sidebar visible si configuée en 'side', peu importe le contenu (évite le saut vers le menu top)
        $sidebarVisible = (MENU_LAYOUT === 'side');
        ?>

        <?php if($sidebarVisible): ?>
        .wrapper { display: flex; width: 100%; align-items: stretch; min-height: 100vh; }
        #sidebar {
            min-width: var(--sidebar-width); max-width: var(--sidebar-width);
            background: #1e293b; color: #fff; transition: all 0.3s;
            position: fixed; height: 100vh; z-index: 999;
        }
        #content { width: 100%; padding-left: var(--sidebar-width); transition: all 0.3s; }
        #sidebar .sidebar-header { padding: 15px 20px; background: #111827; }
        #sidebar ul.components { padding: 10px 0; }
        #sidebar ul li a {
            padding: 8px 20px; font-size: 0.95rem; display: block;
            color: #d1d5db; text-decoration: none; transition: 0.2s;
        }
        #sidebar ul li a:hover, #sidebar ul li.active > a { color: #fff; background: rgba(99, 102, 241, 0.2); }
        #sidebar ul li a i { margin-right: 12px; font-size: 1.2rem; width: 25px; text-align: center; }
        .section-title {
            padding: 20px 20px 8px 20px; font-size: 0.75rem; 
            text-transform: uppercase; letter-spacing: 1px; color: #6366f1; 
            font-weight: 800; opacity: 1 !important;
        }
        .mobile-nav { display: none; }
        @media (max-width: 992px) {
            #sidebar { margin-left: calc(-1 * var(--sidebar-width)); }
            #sidebar.active { margin-left: 0; }
            #content { padding-left: 0; }
            .mobile-nav { display: block; }
        }
        <?php else: ?>
        #content { width: 100%; transition: all 0.3s; }
        <?php endif; ?>

        .navbar {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
            padding: 0.8rem 0;
        }
        .navbar-brand { font-weight: 700; color: var(--primary) !important; }
        .card { border: none; border-radius: 1rem; box-shadow: var(--card-shadow); }
        .footer { background: #1e293b; color: #94a3b8; padding: 2rem 0; margin-top: auto; }
    </style>
</head>
<body>

<?php
// Charger les modules dynamiques
$menuFile = dirname(APPROOT) . '/config/menu.php';
$modules = file_exists($menuFile) ? include($menuFile) : [];
?>

<?php if($sidebarVisible): ?>
<div class="wrapper">
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header border-bottom border-secondary border-opacity-25">
            <a class="text-white text-decoration-none d-flex align-items-center" href="<?php echo BASE_URL; ?>">
                <span class="fw-bold"><?php echo APP_NAME; ?></span>
            </a>
        </div>

        <ul class="list-unstyled components">
            <li>
                <a href="<?php echo BASE_URL; ?>"><i class="bi bi-house"></i> Accueil</a>
            </li>
            
            <?php if($showAppNav && !empty($modules)): ?>
                <li class="section-title">Gestion</li>
                <?php foreach($modules as $mod): ?>
                    <li>
                        <a href="<?php echo BASE_URL . '/' . $mod['route']; ?>">
                            <i class="bi bi-<?php echo $mod['icon'] ?? 'grid'; ?>"></i> <?php echo $mod['label']; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if(SHOW_DOCS || ENABLE_WEB_FORGE): ?>
                <li class="section-title">Outils</li>
                <?php if(SHOW_DOCS): ?>
                    <li><a href="<?php echo BASE_URL; ?>/docs"><i class="bi bi-journal-code"></i> Documentation</a></li>
                <?php endif; ?>
                <?php if(ENABLE_WEB_FORGE): ?>
                    <li class="nav-divider small text-muted text-uppercase fw-bold opacity-50 px-3 mt-4 mb-2" style="font-size: 0.65rem">Forge Tools</li>
                    <li><a href="<?php echo BASE_URL; ?>/forge/dashboard" class="text-primary fw-bold"><i class="bi bi-hammer"></i> Dashboard SQL</a></li>
                    <?php if(defined('IS_GENERATOR') && IS_GENERATOR): ?>
                        <li><a href="<?php echo BASE_URL; ?>/forge" class="text-success fw-bold"><i class="bi bi-rocket-takeoff"></i> Nouveau Projet</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>
        </ul>

        <?php if(AUTH_REQUIRED): ?>
        <div class="position-absolute bottom-0 w-100 p-3 border-top border-secondary border-opacity-10">
            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="d-flex align-items-center justify-content-between text-muted small">
                    <span><i class="bi bi-person-circle me-1"></i> <?php echo $_SESSION['user_name']; ?></span>
                    <a href="<?php echo BASE_URL; ?>/auth/logout" class="text-danger" title="Déconnexion"><i class="bi bi-power"></i></a>
                </div>
            <?php else: ?>
                <a href="<?php echo BASE_URL; ?>/auth/login" class="btn btn-sm btn-primary w-100 rounded-pill">Connexion</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </nav>

    <!-- Page Content -->
    <div id="content">
        <?php if($sidebarVisible): ?>
        <nav class="navbar navbar-expand-lg navbar-light mobile-nav d-lg-none">
            <div class="container-fluid">
                <button type="button" id="sidebarCollapse" class="btn btn-primary btn-sm">
                    <i class="bi bi-list"></i> Menu
                </button>
            </div>
        </nav>
        <?php endif; ?>
<?php else: ?>
    <!-- Top Menu Default -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>">
                <?php echo APP_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>">Accueil</a></li>
                    
                    <?php if($showAppNav): ?>
                        <?php foreach($modules as $mod): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo BASE_URL . '/' . $mod['route']; ?>"><?php echo $mod['label']; ?></a>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <?php if(SHOW_DOCS): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/docs">Documentation</a></li>
                    <?php endif; ?>
                    <?php if(ENABLE_WEB_FORGE): ?>
                        <li class="nav-item"><a class="nav-link text-primary fw-bold" href="<?php echo BASE_URL; ?>/forge">Administration</a></li>
                    <?php endif; ?>
                    
                    <?php if(AUTH_REQUIRED): ?>
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <li class="nav-item ms-lg-3 dropdown">
                                <a class="nav-link dropdown-toggle btn btn-light px-3 py-2 rounded-pill" href="#" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle"></i> <?php echo $_SESSION['user_name']; ?>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm mt-2 border-0">
                                    <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/auth/logout">Déconnexion</a></li>
                                </ul>
                            </li>
                        <?php else: ?>
                            <li class="nav-item ms-lg-3"><a class="btn btn-primary px-4 rounded-pill" href="<?php echo BASE_URL; ?>/auth/login">Connexion</a></li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
<?php endif; ?>

<div class="container-fluid mt-4 px-lg-5">
    <?php if(isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?php echo $_SESSION['flash']['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['flash']['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
</div>
