<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-trash"></i> Supprimer une salle</h2>
    <a href="index.php?url=admin/salles" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i> 
            <strong>Attention!</strong> Cette action est irréversible.
        </div>
        
        <h5>Êtes-vous sûr de vouloir supprimer cette salle ?</h5>
        
        <div class="row mt-3">
            <div class="col-md-6">
                <strong>Nom:</strong> <?php echo htmlspecialchars($salle['nom']); ?>
            </div>
            <div class="col-md-6">
                <strong>Type:</strong> <?php echo htmlspecialchars($salle['type_salle']); ?>
            </div>
        </div>
        
        <div class="row mt-2">
            <div class="col-md-6">
                <strong>Capacité:</strong> <?php echo htmlspecialchars($salle['capacite']); ?> personnes
            </div>
            <div class="col-md-6">
                <strong>Équipements:</strong> <?php echo htmlspecialchars($salle['equipements'] ?: 'Non spécifié'); ?>
            </div>
        </div>
        
        <?php if (!empty($salle['description'])): ?>
            <div class="mt-2">
                <strong>Description:</strong><br>
                <?php echo htmlspecialchars($salle['description']); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="index.php?url=admin/deleteSalle/<?php echo $salle['id']; ?>" class="mt-4">
            <input type="hidden" name="csrf_token" value="<?php echo Session::generateCSRFToken(); ?>">
            
            <div class="d-flex justify-content-between">
                <a href="index.php?url=admin/salles" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Annuler
                </a>
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Supprimer définitivement
                </button>
            </div>
        </form>
    </div>
</div>
