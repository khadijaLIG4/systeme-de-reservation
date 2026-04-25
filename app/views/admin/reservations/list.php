<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-calendar3"></i> Gestion des réservations</h2>
    <a href="index.php?url=admin/reservations&order=<?= $filters['order'] == 'ASC' ? 'DESC' : 'ASC' ?>&salle_id=<?= $filters['salle_id'] ?? '' ?>&utilisateur_id=<?= $filters['utilisateur_id'] ?? '' ?>&date=<?= $filters['date'] ?? '' ?>&statut=<?= $filters['statut'] ?? '' ?>" class="btn btn-outline-secondary">
        <i class="bi bi-sort-<?= $filters['order'] == 'ASC' ? 'down' : 'up' ?>"></i> Trier <?= $filters['order'] == 'ASC' ? 'décroissant' : 'croissant' ?>
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="index.php">
            <input type="hidden" name="url" value="admin/reservations">
            <div class="row g-3">
                <div class="col-md-3">
                    <select class="form-select" name="salle_id">
                        <option value="">Toutes les salles</option>
                        <?php foreach ($salles as $salle): ?>
                            <option value="<?php echo $salle['id']; ?>" 
                                    <?php echo ($filters['salle_id'] ?? '') == $salle['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($salle['nom']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <select class="form-select" name="utilisateur_id">
                        <option value="">Tous les utilisateurs</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?php echo $user['id']; ?>" 
                                    <?php echo ($filters['utilisateur_id'] ?? '') == $user['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($user['nom']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <input type="date" class="form-control" name="date" 
                           value="<?php echo htmlspecialchars($filters['date'] ?? ''); ?>">
                </div>
                
                 <div class="col-md-2">
                    <select class="form-select" name="statut">
                        <option value="">Tous les statuts</option>
                        <option value="confirmee" <?php echo ($filters['statut'] ?? '') === 'confirmee' ? 'selected' : ''; ?>>Confirmée</option>
                        <option value="encour" <?php echo ($filters['statut'] ?? '') === 'encour' ? 'selected' : ''; ?>>En cours</option>
                        <option value="fini" <?php echo ($filters['statut'] ?? '') === 'fini' ? 'selected' : ''; ?>>Fini</option>
                        <option value="annulee" <?php echo ($filters['statut'] ?? '') === 'annulee' ? 'selected' : ''; ?>>Annulée</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="bi bi-search"></i> Filtrer
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($reservations)): ?>
            <div class="text-center py-4">
                <i class="bi bi-calendar3 fs-1 text-muted"></i>
                <p class="text-muted mt-2">Aucune réservation trouvée</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Utilisateur</th>
                            <th>Salle</th>
                            <th>Date</th>
                            <th>Créneau</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservations as $reservation): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($reservation['utilisateur_nom']); ?></td>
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
                                    <span class="badge bg-<?php 
                                        $statutAffichage = $reservation['statut'];
                                        $currentDate = date('Y-m-d');
                                        $currentTime = date('H:i:s');
                                        if ($reservation['statut'] === 'confirmee') {
                                            if ($reservation['date_reservation'] > $currentDate || ($reservation['date_reservation'] == $currentDate && $reservation['heure_debut'] > $currentTime)) {
                                                $statutAffichage = 'confirmee';
                                            } elseif ($reservation['date_reservation'] == $currentDate && $reservation['heure_debut'] <= $currentTime && $reservation['heure_fin'] >= $currentTime) {
                                                $statutAffichage = 'encour';
                                            } else {
                                                $statutAffichage = 'fini';
                                            }
                                        }
                                        if ($statutAffichage === 'confirmee') echo 'success';
                                        elseif ($statutAffichage === 'encour') echo 'warning';
                                        elseif ($statutAffichage === 'fini') echo 'secondary';
                                        else echo 'danger';
                                    ?>">
                                        <?php 
                                        if ($statutAffichage === 'confirmee') echo 'Confirmée';
                                        elseif ($statutAffichage === 'encour') echo 'En cours';
                                        elseif ($statutAffichage === 'fini') echo 'Fini';
                                        else echo 'Annulée';
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <?php 
                                    $statutAffichage = $reservation['statut'];
                                    $currentDate = date('Y-m-d');
                                    $currentTime = date('H:i:s');
                                    if ($reservation['statut'] === 'confirmee') {
                                        if ($reservation['date_reservation'] > $currentDate || ($reservation['date_reservation'] == $currentDate && $reservation['heure_debut'] > $currentTime)) {
                                            $statutAffichage = 'confirmee';
                                        } elseif ($reservation['date_reservation'] == $currentDate && $reservation['heure_debut'] <= $currentTime && $reservation['heure_fin'] >= $currentTime) {
                                            $statutAffichage = 'encour';
                                        } else {
                                            $statutAffichage = 'fini';
                                        }
                                    }
                                    if ($statutAffichage === 'confirmee'): ?>
                                        <a href="index.php?url=admin/cancelReservation/<?php echo $reservation['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-x-circle"></i> Annuler
                                        </a>
                                    <?php elseif ($statutAffichage === 'encour'): ?>
                                        <span class="text-muted">En cours</span>
                                    <?php elseif ($statutAffichage === 'fini'): ?>
                                        <span class="text-muted">Terminée</span>
                                    <?php else: ?>
                                        <span class="text-muted">Annulée</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
