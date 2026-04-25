<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-plus-circle"></i> Ajouter une salle</h2>
    <a href="index.php?url=admin/salles" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="index.php?url=admin/addSalle">
            <input type="hidden" name="csrf_token" value="<?php echo Session::generateCSRFToken(); ?>">
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom de la salle *</label>
                        <input type="text" class="form-control" id="nom" name="nom" 
                               value="<?php echo htmlspecialchars($old['nom'] ?? ''); ?>" required>
                        <?php if (isset($errors['nom'])): ?>
                            <div class="text-danger small"><?php echo htmlspecialchars($errors['nom']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="type_salle" class="form-label">Type de salle *</label>
                        <select class="form-select" id="type_salle" name="type_salle" required>
                            <option value="">Sélectionner...</option>
                            <option value="Réunion" <?php echo ($old['type_salle'] ?? '') === 'Réunion' ? 'selected' : ''; ?>>Réunion</option>
                            <option value="Coworking" <?php echo ($old['type_salle'] ?? '') === 'Coworking' ? 'selected' : ''; ?>>Coworking</option>
                            <option value="Salle de conférence" <?php echo ($old['type_salle'] ?? '') === 'Salle de conférence' ? 'selected' : ''; ?>>Salle de conférence</option>
                            <option value="Bureau individuel" <?php echo ($old['type_salle'] ?? '') === 'Bureau individuel' ? 'selected' : ''; ?>>Bureau individuel</option>
                        </select>
                        <?php if (isset($errors['type_salle'])): ?>
                            <div class="text-danger small"><?php echo htmlspecialchars($errors['type_salle']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="capacite" class="form-label">Capacité (personnes) *</label>
                        <input type="number" class="form-control" id="capacite" name="capacite" 
                               value="<?php echo htmlspecialchars($old['capacite'] ?? ''); ?>" 
                               min="1" max="500" required>
                        <?php if (isset($errors['capacite'])): ?>
                            <div class="text-danger small"><?php echo htmlspecialchars($errors['capacite']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="equipements" class="form-label">Équipements</label>
                        <input type="text" class="form-control" id="equipements" name="equipements" 
                               value="<?php echo htmlspecialchars($old['equipements'] ?? ''); ?>" 
                               placeholder="Ex: Projecteur, Tableau blanc, WiFi...">
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($old['description'] ?? ''); ?></textarea>
                <?php if (isset($errors['description'])): ?>
                    <div class="text-danger small"><?php echo htmlspecialchars($errors['description']); ?></div>
                <?php endif; ?>
                <small class="text-muted">Si vous remplissez ce champ, il doit contenir au moins 20 caractères</small>
            </div>
            
            <?php if (isset($errors['general'])): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($errors['general']); ?></div>
            <?php endif; ?>
            
            <div class="d-flex justify-content-between">
                <a href="index.php?url=admin/salles" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Ajouter la salle
                </button>
            </div>
        </form>
    </div>
</div>
