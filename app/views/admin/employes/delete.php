<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-trash"></i> Supprimer un employé</h2>
    <a href="index.php?url=admin/employes" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i> 
            <strong>Attention!</strong> Cette action est irréversible.
        </div>
        
        <h5>Êtes-vous sûr de vouloir supprimer cet employé ?</h5>
        
        <div class="row mt-3">
            <div class="col-md-6">
                <strong>Nom:</strong> <?php echo htmlspecialchars($employe['nom']); ?>
            </div>
            <div class="col-md-6">
                <strong>Login:</strong> <?php echo htmlspecialchars($employe['login']); ?>
            </div>
        </div>
        
        <div class="row mt-2">
            <div class="col-md-6">
                <strong>Email:</strong> 
                <a href="mailto:<?php echo htmlspecialchars($employe['email']); ?>">
                    <?php echo htmlspecialchars($employe['email']); ?>
                </a>
            </div>
            <div class="col-md-6">
                <strong>Département:</strong> <?php echo htmlspecialchars($employe['departement'] ?: 'Non spécifié'); ?>
            </div>
        </div>
        
        <form method="POST" action="index.php?url=admin/deleteEmploye/<?php echo $employe['id']; ?>" class="mt-4">
            <input type="hidden" name="csrf_token" value="<?php echo Session::generateCSRFToken(); ?>">
            
            <div class="d-flex justify-content-between">
                <a href="index.php?url=admin/employes" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Annuler
                </a>
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Supprimer définitivement
                </button>
            </div>
        </form>
    </div>
</div>
