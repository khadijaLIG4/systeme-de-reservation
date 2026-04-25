<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-door-open"></i> Gestion des salles</h2>
    <a href="index.php?url=admin/addSalle" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Ajouter une salle
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="index.php?url=admin/salles">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="search" 
                           placeholder="Rechercher..." value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="type">
                        <option value="">Tous les types</option>
                        <?php foreach ($types as $type): ?>
                            <option value="<?php echo htmlspecialchars($type); ?>" 
                                    <?php echo ($filters['type'] ?? '') === $type ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($type); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="bi bi-search"></i> Rechercher
                    </button>
                </div>
                <div class="col-md-3">
                    <a href="index.php?url=admin/salles" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-clockwise"></i> Réinitialiser
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($salles)): ?>
            <div class="text-center py-4">
                <i class="bi bi-door-open fs-1 text-muted"></i>
                <p class="text-muted mt-2">Aucune salle trouvée</p>
                <a href="index.php?url=admin/addSalle" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Ajouter la première salle
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Type</th>
                            <th>Capacité</th>
                            <th>Équipements</th>
                            <th>Réservations</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($salles as $salle): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($salle['nom']); ?></strong>
                                    <?php if (!empty($salle['description'])): ?>
                                        <br><small class="text-muted"><?php echo htmlspecialchars(substr($salle['description'], 0, 50)); ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?php echo htmlspecialchars($salle['type_salle']); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($salle['capacite']); ?> pers.</td>
                                <td><?php echo htmlspecialchars($salle['equipements'] ?: 'Non spécifié'); ?></td>
                                <td>
                                    <span class="badge bg-primary"><?php echo $salle['reservation_count']; ?></span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="index.php?url=admin/editSalle/<?php echo $salle['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="index.php?url=admin/deleteSalle/<?php echo $salle['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
