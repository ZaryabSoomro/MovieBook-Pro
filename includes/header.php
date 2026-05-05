<?php
include_once __DIR__ . '/config.php';
include_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="assets/images/logo.PNG">
    <title>MovieBook Pro | Premium Cinema Experience</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="icon" type="image/x-icon" href="<?php echo BASE_URL; ?>assets/images/logo.png">
    <style>
        /* High Contrast Text Fixes */
        body {
            color: #f8f9fa !important;
        }

        .text-muted {
            color: #ced4da !important;
        }

        /* Even lighter for dark background */
        .form-control::placeholder {
            color: #adb5bd !important;
            opacity: 0.8;
        }

        .form-control,
        .form-select {
            color: #fff !important;
            background-color: #1a1d20 !important;
            /* Darker background for inputs */
            border-color: #495057 !important;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #000 !important;
            color: #fff !important;
            border-color: #ffc107 !important;
            box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25) !important;
        }

        .table {
            color: #f8f9fa !important;
        }

        /* Sidebar Link Fixes */
        .list-group-item-action {
            color: #adb5bd !important;
        }

        .list-group-item-action:hover {
            color: #fff !important;
            background-color: rgba(255, 255, 255, 0.1) !important;
        }

        .list-group-item-action.text-warning {
            color: #ffc107 !important;
        }

        .list-group-item-action.text-danger {
            color: #dc3545 !important;
        }

        /* Movie Card & Trailer Button Fixes */
        .card-overlay {
            background: rgba(0, 0, 0, 0.8) !important;
        }

        .btn-warning {
            color: #000 !important;
            font-weight: bold;
        }

        .badge {
            font-size: 0.9em;
        }

        /* Link Colors */
        a {
            text-decoration: none;
        }
 @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap');

/* ===== NAVBAR ===== */
.premium-navbar {
    background: rgba(0, 0, 0, 0.75);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(255, 193, 7, 0.15);
    transition: all 0.3s ease;
}

/* Brand */
.navbar-brand {
    font-family: 'Bebas Neue', sans-serif !important;
    font-size: 1.6rem;
    letter-spacing: 3px;
    transition: 0.3s ease;
}

.navbar-brand:hover { transform: scale(1.04); }

.navbar-brand span.text-warning {
    font-family: 'Bebas Neue', sans-serif !important;
}

/* Nav Links */
.navbar-nav .nav-link {
    font-family: 'Outfit', sans-serif !important;
    font-weight: 500;
    font-size: 0.88rem;
    letter-spacing: 0.8px;
    position: relative;
    margin: 0 8px;
    transition: 0.3s ease;
    color: rgba(255,255,255,0.75) !important;
}

.navbar-nav .nav-link::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    background: #FFB400;
    bottom: -4px;
    left: 0;
    transition: 0.3s ease;
    border-radius: 2px;
}

.navbar-nav .nav-link:hover::after { width: 100%; }
.navbar-nav .nav-link:hover { color: #FFB400 !important; }

/* Dropdown */
.dropdown-menu {
    font-family: 'Outfit', sans-serif !important;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(20px);
    background: rgba(15,15,20,0.95) !important;
    padding: 8px;
    margin-top: 10px !important;
}

.dropdown-item {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.85rem;
    font-weight: 400;
    color: rgba(255,255,255,0.65) !important;
    border-radius: 8px;
    padding: 9px 14px;
    transition: all 0.2s ease;
    letter-spacing: 0.3px;
}

.dropdown-item:hover {
    background: rgba(255,180,0,0.1) !important;
    color: #FFB400 !important;
}

.dropdown-item.text-danger { color: #ff6b6b !important; }
.dropdown-item.text-danger:hover {
    background: rgba(220,53,69,0.1) !important;
    color: #ff6b6b !important;
}

.dropdown-divider {
    border-color: rgba(255,255,255,0.07) !important;
    margin: 4px 8px;
}

/* Buttons */
.btn-warning {
    font-family: 'Outfit', sans-serif !important;
    font-weight: 600;
    font-size: 0.82rem;
    letter-spacing: 0.5px;
    transition: 0.3s ease;
    background: linear-gradient(135deg, #FFB400, #FF8C00) !important;
    border: none !important;
    color: #000 !important;
}

.btn-warning:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255,180,0,0.4) !important;
}

.btn-outline-light {
    font-family: 'Outfit', sans-serif !important;
    font-weight: 500;
    font-size: 0.82rem;
    letter-spacing: 0.5px;
    border-color: rgba(255,255,255,0.25) !important;
    color: rgba(255,255,255,0.8) !important;
    transition: all 0.25s ease;
}

.btn-outline-light:hover {
    background: rgba(255,255,255,0.08) !important;
    border-color: rgba(255,255,255,0.5) !important;
    color: #fff !important;
    transform: translateY(-1px);
}

/* Admin link */
.nav-link.text-warning.fw-bold {
    font-family: 'Outfit', sans-serif !important;
    font-weight: 700 !important;
    letter-spacing: 0.5px;
}
    </style>
</head>

<body class="bg-dark text-light">

    <header>
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top premium-navbar">
            <div class="container">
                <a class="navbar-brand fw-bold text-uppercase" href="<?php echo BASE_URL; ?>">
                    <i class="fas fa-film text-warning me-2"></i>MovieBook <span class="text-warning">Pro</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center">
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>#movies">Movies</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>pages/about.php">About</a>
                        </li>
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'user'): ?>

                            <!-- USER DROPDOWN -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-circle me-1"></i> Account
                                </a>
                                <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="<?php echo BASE_URL; ?>pages/dashboard.php">
                                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo BASE_URL; ?>pages/profile.php">
                                            <i class="fas fa-user me-2"></i>Profile
                                        </a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>pages/logout.php">
                                            <i class="fas fa-power-off me-2"></i>Logout
                                        </a>
                                    </li>
                                </ul>
                            </li>

                        <?php elseif (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin'): ?>

                            <!-- ADMIN DIRECT LINK -->
                            <li class="nav-item">
                                <a class="nav-link text-warning fw-bold" href="<?php echo BASE_URL; ?>admin/dashboard.php">
                                    <i class="fas fa-shield-alt me-1"></i> Admin Panel
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-danger" href="<?php echo BASE_URL; ?>pages/logout.php">
                                    <i class="fas fa-power-off me-1"></i> Logout
                                </a>
                            </li>

                        <?php else: ?>
                            <li class="nav-item ms-lg-2">
                                <a class="btn btn-outline-light btn-sm px-4 rounded-pill" href="<?php echo BASE_URL; ?>pages/login.php">Login</a>
                            </li>
                            <li class="nav-item ms-lg-2">
                                <a class="btn btn-warning btn-sm px-4 rounded-pill text-dark fw-bold" href="<?php echo BASE_URL; ?>pages/register.php">Sign Up</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="py-5 mt-5">