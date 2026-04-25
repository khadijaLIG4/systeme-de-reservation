<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-speedometer2"></i> Tableau de bord</h2>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $stats['total_salles']; ?></h4>
                        <p class="mb-0">Salles</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-door-open fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $stats['total_employes']; ?></h4>
                        <p class="mb-0">Employés</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-people fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $stats['total_reservations']; ?></h4>
                        <p class="mb-0">Réservations</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-calendar3 fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $stats['reservations_today']; ?></h4>
                        <p class="mb-0">Réservations aujourd'hui</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-calendar-day fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Réservations récentes</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recentReservations)): ?>
                    <p class="text-muted">Aucune réservation récente</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Salle</th>
                                    <th>Utilisateur</th>
                                    <th>Date</th>
                                    <th>Créneau</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentReservations as $reservation): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($reservation['salle_nom']); ?></td>
                                        <td><?php echo htmlspecialchars($reservation['utilisateur_nom']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($reservation['date_reservation'])); ?></td>
                                        <td><?php echo htmlspecialchars($reservation['creneau_libelle']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $reservation['statut'] === 'confirmee' ? 'success' : 'danger'; ?>">
                                                <?php echo htmlspecialchars($reservation['statut']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-lightning"></i> Actions rapides</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="index.php?url=admin/addSalle" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Ajouter une salle
                    </a>
                    <a href="index.php?url=admin/addEmploye" class="btn btn-success">
                        <i class="bi bi-person-plus"></i> Ajouter un employé
                    </a>
                    <a href="index.php?url=admin/reservations" class="btn btn-info">
                        <i class="bi bi-calendar3"></i> Voir toutes les réservations
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
