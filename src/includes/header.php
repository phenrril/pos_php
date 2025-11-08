<?php 
// Configurar UTF-8 desde el inicio
header('Content-Type: text/html; charset=utf-8');
ini_set('default_charset', 'utf-8');

session_start();
if (empty($_SESSION['active'])) {
    header('location: ../');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, user-scalable=yes" />
    <meta name="description" content="Sistema de Punto de Venta para Tienda de Ropa" />
    <meta name="author" content="" />
    <meta name="mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <title>Panel de Administración</title>
    <link href="../assets/css/styles.css" rel="stylesheet" />
    <link href="../assets/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
    <link href="../assets/css/responsive.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/js/jquery-ui/jquery-ui.min.css">
    <script src="../assets/js/all.min.js" crossorigin="anonymous"></script>
    <script src='https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js'></script>
    <style>
        /* Navbar Superior Mejorado */
        .sb-topnav {
            background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 0.5rem 1rem;
            border-bottom: none;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.2rem;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: opacity 0.3s;
        }
        
        .navbar-brand:hover {
            opacity: 0.9;
            color: white !important;
        }
        
        .navbar-brand::before {
            content: '';
            display: inline-block;
            width: 32px;
            height: 32px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            margin-right: 8px;
        }
        
        #sidebarToggle {
            color: white !important;
            opacity: 0.9;
            transition: all 0.3s;
            border-radius: 8px;
            padding: 8px 12px;
        }
        
        #sidebarToggle:hover {
            background: rgba(255, 255, 255, 0.15);
            opacity: 1;
            transform: scale(1.05);
        }
        
        /* Dropdown de Usuario Mejorado */
        .nav-link.dropdown-toggle {
            color: white !important;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .nav-link.dropdown-toggle:hover {
            background: rgba(255, 255, 255, 0.15);
        }
        
        .nav-link.dropdown-toggle::after {
            margin-left: 8px;
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            border-radius: 12px;
            padding: 8px;
            margin-top: 8px;
            min-width: 220px;
        }
        
        .dropdown-item {
            padding: 12px 16px;
            border-radius: 8px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #495057;
            font-weight: 500;
        }
        
        .dropdown-item:hover {
            background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
            color: white;
            transform: translateX(4px);
        }
        
        .dropdown-item i {
            width: 20px;
            text-align: center;
        }
        
        .dropdown-divider {
            margin: 8px 0;
            border-color: #e0e0e0;
        }
        
        .user-info-header {
            padding: 12px 16px;
            background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
            color: white;
            border-radius: 8px;
            margin-bottom: 8px;
        }
        
        .user-info-header .user-name {
            font-weight: 600;
            font-size: 0.95rem;
            margin: 0;
        }
        
        .user-info-header .user-email {
            font-size: 0.8rem;
            opacity: 0.9;
            margin: 4px 0 0 0;
        }
        
        /* Sidebar Mejorado */
        .sb-sidenav {
            background: linear-gradient(180deg, #2d3748 0%, #1a202c 100%) !important;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .sb-sidenav .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            padding: 14px 20px;
            margin: 4px 8px;
            border-radius: 10px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }
        
        .sb-sidenav .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
            transform: scaleY(0);
            transition: transform 0.3s;
        }
        
        .sb-sidenav .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white !important;
            transform: translateX(4px);
            padding-left: 24px;
        }
        
        .sb-sidenav .nav-link:hover::before {
            transform: scaleY(1);
        }
        
        .sb-sidenav .nav-link.active {
            background: linear-gradient(135deg, rgba(33, 147, 176, 0.2) 0%, rgba(109, 213, 237, 0.2) 100%);
            color: white !important;
            border-left: 4px solid #2193b0;
        }
        
        .sb-sidenav .nav-link.active::before {
            transform: scaleY(1);
        }
        
        .sb-nav-link-icon {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            transition: transform 0.3s;
        }
        
        .sb-sidenav .nav-link:hover .sb-nav-link-icon {
            transform: scale(1.15);
        }
        
        /* Scrollbar personalizado para sidebar */
        .sb-sidenav-menu::-webkit-scrollbar {
            width: 6px;
        }
        
        .sb-sidenav-menu::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }
        
        .sb-sidenav-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
        }
        
        .sb-sidenav-menu::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1rem;
            }
            
            .sb-sidenav .nav-link {
                padding: 12px 16px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-store"></i>
            Tienda de Ropa - POS
        </a>
        <button class="btn btn-link btn-sm order-1 order-lg-0" id="sidebarToggle" href="#">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Navbar-->
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="userDropdown" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-user-circle"></i>
                    <span style="margin-left: 5px;"><?php echo htmlspecialchars($_SESSION['nombre'] ?? 'Usuario'); ?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                    <div class="user-info-header">
                        <div class="user-name">
                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['nombre'] ?? 'Usuario'); ?>
                        </div>
                        <div class="user-email">
                            <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($_SESSION['user'] ?? ''); ?>
                        </div>
                    </div>
                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#nuevo_pass">
                        <i class="fas fa-user-edit"></i> Perfil
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="salir.php">
                        <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                    </a>
                </div>
            </li>
        </ul>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <a class="nav-link" href="ventas.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-cash-register"></i></div>
                            Punto de Venta
                        </a>
                        <a class="nav-link" href="clientes.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                            Clientes
                        </a>
                        <a class="nav-link" href="lista_ventas.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
                            Lista de Ventas
                        </a>
                        <a class="nav-link" href="productos.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tshirt"></i></div>
                            Productos
                        </a>
                        <a class="nav-link" href="estadisticas.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-line"></i></div>
                            Estadísticas
                        </a>
                        <a class="nav-link" href="reporte.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-bar"></i></div>
                            Reportes
                        </a>
                        <a class="nav-link" href="usuarios.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-user-tie"></i></div>
                            Usuarios
                        </a>
                        <a class="nav-link" href="config.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-cogs"></i></div>
                            Configuración
                        </a>
                    </div>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid mt-2">
                
<script>
// Marcar página activa en el sidebar
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.sb-sidenav .nav-link');
    
    navLinks.forEach(link => {
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage || (currentPage === '' && linkPage === 'index.php')) {
            link.classList.add('active');
        }
    });
});
</script>
