<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-door-open"></i> Salles disponibles</h2>
    <a href="index.php?url=membre/myReservations" class="btn btn-outline-primary">
        <i class="bi bi-calendar3"></i> Mes réservations
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="index.php" id="filterForm">
            <input type="hidden" name="url" value="membre/salles">
            <div class="row g-3">
                <div class="col-md-6">
                    <input type="text" class="form-control" name="search" 
                           placeholder="Rechercher une salle..." value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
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
            </div>
        </form>
    </div>
</div>

<div class="row">
    <?php if (empty($salles)): ?>
        <div class="col-12">
            <div class="text-center py-4">
                <i class="bi bi-door-open fs-1 text-muted"></i>
                <p class="text-muted mt-2">Aucune salle trouvée</p>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($salles as $salle): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <?php echo htmlspecialchars($salle['nom']); ?>
                            <span class="badge bg-info float-end"><?php echo htmlspecialchars($salle['type_salle']); ?></span>
                        </h5>
                        
                        <p class="card-text">
                            <?php if (!empty($salle['description'])): ?>
                                <?php echo htmlspecialchars(substr($salle['description'], 0, 100)); ?>...
                                <br><br>
                            <?php endif; ?>
                            
                            <strong>Capacité:</strong> <?php echo htmlspecialchars($salle['capacite']); ?> personnes<br>
                            <strong>Équipements:</strong> <?php echo htmlspecialchars($salle['equipements'] ?: 'Non spécifié'); ?>
                        </p>
                        
                        <div class="d-flex justify-content-between">
                            <a href="index.php?url=membre/detailSalle/<?php echo $salle['id']; ?>" class="btn btn-outline-primary">
                                <i class="bi bi-eye"></i> Détails
                            </a>
                            <a href="index.php?url=membre/addReservation&salle_id=<?php echo $salle['id']; ?>" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Réserver
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
