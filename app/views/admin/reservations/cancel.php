<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-x-circle"></i> Annuler une réservation</h2>
    <a href="index.php?url=admin/reservations" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i> 
            <strong>Attention!</strong> Cette action est irréversible.
        </div>
        
        <h5>Êtes-vous sûr de vouloir annuler cette réservation ?</h5>
        
        <div class="row mt-3">
            <div class="col-md-6">
                <strong>Utilisateur:</strong> <?php echo htmlspecialchars($reservation['utilisateur_nom']); ?>
            </div>
            <div class="col-md-6">
                <strong>Salle:</strong> <?php echo htmlspecialchars($reservation['salle_nom']); ?>
            </div>
        </div>
        
        <div class="row mt-2">
            <div class="col-md-6">
                <strong>Date:</strong> <?php echo date('d/m/Y', strtotime($reservation['date_reservation'])); ?>
            </div>
            <div class="col-md-6">
                <strong>Créneau:</strong> <?php echo htmlspecialchars($reservation['creneau_libelle']); ?>
                <br><small class="text-muted">
                    <?php echo date('H:i', strtotime($reservation['heure_debut'])); ?> - 
                    <?php echo date('H:i', strtotime($reservation['heure_fin'])); ?>
                </small>
            </div>
        </div>
        
        <div class="mt-2">
            <strong>Statut actuel:</strong> 
            <span class="badge bg-success"><?php echo htmlspecialchars($reservation['statut']); ?></span>
        </div>
        
        <form method="POST" action="index.php?url=admin/cancelReservation/<?php echo $reservation['id']; ?>" class="mt-4">
            <input type="hidden" name="csrf_token" value="<?php echo Session::generateCSRFToken(); ?>">
            
            <div class="d-flex justify-content-between">
                <a href="index.php?url=admin/reservations" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Annuler
                </a>
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-x-circle"></i> Confirmer l'annulation
                </button>
            </div>
        </form>
    </div>
</div>
