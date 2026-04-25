<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Système de Réservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/public/css/style.css" rel="stylesheet">
</head>
<body>
    <?php
    $flashMessages = Session::getAllFlash();
    foreach ($flashMessages as $type => $message):
    ?>
        <div class="alert alert-<?php echo $type === 'error' ? 'danger' : $type; ?> alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endforeach; ?>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-calendar-check"></i> Réservations
            </a>
            
            <?php if (Session::isLogged()): ?>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <?php if (Session::hasRole('administrateur')): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?url=admin/dashboard">
                                    <i class="bi bi-speedometer2"></i> Tableau de bord
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                    <i class="bi bi-door-open"></i> Salles
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="index.php?url=admin/salles">Liste des salles</a></li>
                                    <li><a class="dropdown-item" href="index.php?url=admin/addSalle">Ajouter une salle</a></li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                    <i class="bi bi-people"></i> Employés
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="index.php?url=admin/employes">Liste des employés</a></li>
                                    <li><a class="dropdown-item" href="index.php?url=admin/addEmploye">Ajouter un employé</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?url=admin/reservations">
                                    <i class="bi bi-calendar3"></i> Réservations
                                </a>
                            </li>
                        <?php elseif (Session::hasRole('employe')): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?url=employe/dashboard">
                                    <i class="bi bi-speedometer2"></i> Tableau de bord
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?url=employe/addReservation">
                                    <i class="bi bi-plus-circle"></i> Nouvelle réservation
                                </a>
                            </li>
                        <?php elseif (Session::hasRole('membre')): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?url=membre/salles">
                                    <i class="bi bi-door-open"></i> Salles
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?url=membre/myReservations">
                                    <i class="bi bi-calendar3"></i> Mes réservations
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                    
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> 
                                <?php echo htmlspecialchars(Session::get('user_nom')); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="index.php?url=auth/logout">
                                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                                </a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <main class="container mt-4">
