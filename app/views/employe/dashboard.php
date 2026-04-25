<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-speedometer2"></i> Tableau de bord</h2>
    <a href="index.php?url=employe/addReservation" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nouvelle réservation
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Réservations à venir</h5>
            </div>
            <div class="card-body">
                <?php if (empty($upcoming)): ?>
                    <p class="text-muted">Aucune réservation à venir</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Salle</th>
                                    <th>Date</th>
                                    <th>Créneau</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($upcoming as $reservation): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($reservation['salle_nom']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($reservation['date_reservation'])); ?></td>
                                        <td>
                                            <?php echo htmlspecialchars($reservation['creneau_libelle']); ?>
                                            <br><small class="text-muted">
                                                <?php echo date('H:i', strtotime($reservation['heure_debut'])); ?> - 
                                                <?php echo date('H:i', strtotime($reservation['heure_fin'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <a href="index.php?url=employe/cancelReservation/<?php echo $reservation['id']; ?>" 
                                               class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-x-circle"></i> Annuler
                                            </a>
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
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Historique</h5>
            </div>
            <div class="card-body">
                <?php if (empty($past)): ?>
                    <p class="text-muted">Aucune réservation passée</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Salle</th>
                                    <th>Date</th>
                                    <th>Créneau</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($past, 0, 10) as $reservation): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($reservation['salle_nom']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($reservation['date_reservation'])); ?></td>
                                        <td>
                                            <?php echo htmlspecialchars($reservation['creneau_libelle']); ?>
                                            <br><small class="text-muted">
                                                <?php echo date('H:i', strtotime($reservation['heure_debut'])); ?> - 
                                                <?php echo date('H:i', strtotime($reservation['heure_fin'])); ?>
                                            </small>
                                        </td>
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
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informations</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Total de réservations:</strong> <?php echo count($upcoming) + count($past); ?></p>
                <p><strong>Réservations à venir:</strong> <?php echo count($upcoming); ?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Réservations passées:</strong> <?php echo count($past); ?></p>
                <p><strong>Utilisateur:</strong> <?php echo htmlspecialchars(Session::get('user_nom')); ?></p>
            </div>
        </div>
    </div>
</div>
