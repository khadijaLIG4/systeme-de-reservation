<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil"></i> Modifier l'employé</h2>
    <a href="index.php?url=admin/employes" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="index.php?url=admin/editEmploye/<?php echo $employe['id']; ?>">
            <input type="hidden" name="csrf_token" value="<?php echo Session::generateCSRFToken(); ?>">
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom complet *</label>
                        <input type="text" class="form-control" id="nom" name="nom" 
                               value="<?php echo htmlspecialchars($old['nom'] ?? $employe['nom']); ?>" required>
                        <?php if (isset($errors['nom'])): ?>
                            <div class="text-danger small"><?php echo htmlspecialchars($errors['nom']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo htmlspecialchars($old['email'] ?? $employe['email']); ?>" required>
                        <?php if (isset($errors['email'])): ?>
                            <div class="text-danger small"><?php echo htmlspecialchars($errors['email']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="departement" class="form-label">Département</label>
                <input type="text" class="form-control" id="departement" name="departement" 
                       value="<?php echo htmlspecialchars($old['departement'] ?? $employe['departement']); ?>" 
                       placeholder="Ex: Marketing, Informatique, RH...">
            </div>
            
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                <strong>Login:</strong> <?php echo htmlspecialchars($employe['login']); ?>
            </div>
            
            <?php if (isset($errors['general'])): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($errors['general']); ?></div>
            <?php endif; ?>
            
            <div class="d-flex justify-content-between">
                <a href="index.php?url=admin/employes" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Modifier l'employé
                </button>
            </div>
        </form>
    </div>
</div>
