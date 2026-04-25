<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-eye"></i> Détails de l'employé</h2>
    <a href="index.php?url=admin/employes" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person"></i> Informations</h5>
            </div>
            <div class="card-body">
                <p><strong>Nom:</strong> <?php echo htmlspecialchars($employe['nom']); ?></p>
                <p><strong>Login:</strong> <?php echo htmlspecialchars($employe['login']); ?></p>
                <p><strong>Email:</strong> 
                    <a href="mailto:<?php echo htmlspecialchars($employe['email']); ?>">
                        <?php echo htmlspecialchars($employe['email']); ?>
                    </a>
                </p>
                <p><strong>Département:</strong> <?php echo htmlspecialchars($employe['departement'] ?: 'Non spécifié'); ?></p>
                
                <div class="mt-3">
                    <a href="index.php?url=admin/editEmploye/<?php echo $employe['id']; ?>" class="btn btn-sm btn-outline-primary me-2">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                    <a href="index.php?url=admin/deleteEmploye/<?php echo $employe['id']; ?>" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash"></i> Supprimer
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-calendar3"></i> Réservations</h5>
            </div>
            <div class="card-body">
                <?php if (empty($reservations)): ?>
                    <p class="text-muted">Aucune réservation</p>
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
                                <?php foreach ($reservations as $reservation): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($reservation['salle_nom']); ?></td>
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
</div>
