<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people"></i> Gestion des employés</h2>
    <a href="index.php?url=admin/addEmploye" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Ajouter un employé
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($employes)): ?>
            <div class="text-center py-4">
                <i class="bi bi-people fs-1 text-muted"></i>
                <p class="text-muted mt-2">Aucun employé trouvé</p>
                <a href="index.php?url=admin/addEmploye" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Ajouter le premier employé
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Login</th>
                            <th>Département</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employes as $employe): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($employe['nom']); ?></strong>
                                </td>
                                <td>
                                    <a href="mailto:<?php echo htmlspecialchars($employe['email']); ?>" class="text-decoration-none">
                                        <?php echo htmlspecialchars($employe['email']); ?>
                                    </a>
                                </td>
                                <td><?php echo htmlspecialchars($employe['login']); ?></td>
                                <td><?php echo htmlspecialchars($employe['departement'] ?: 'Non spécifié'); ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="index.php?url=admin/detailEmploye/<?php echo $employe['id']; ?>" 
                                           class="btn btn-sm btn-outline-info" title="Voir les détails">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="index.php?url=admin/editEmploye/<?php echo $employe['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="index.php?url=admin/deleteEmploye/<?php echo $employe['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger" title="Supprimer">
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
