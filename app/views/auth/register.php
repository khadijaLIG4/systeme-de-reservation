<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow">
            <div class="card-body">
                <h3 class="card-title text-center mb-4">
                    <i class="bi bi-person-plus"></i> Inscription
                </h3>
                
                <form method="POST" action="index.php?url=auth/register">
                    <input type="hidden" name="csrf_token" value="<?php echo Session::generateCSRFToken(); ?>">
                    
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom complet</label>
                        <input type="text" class="form-control" id="nom" name="nom" 
                               value="<?php echo htmlspecialchars($old['nom'] ?? ''); ?>" required>
                        <?php if (isset($errors['nom'])): ?>
                            <div class="text-danger small"><?php echo htmlspecialchars($errors['nom']); ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>" required>
                        <?php if (isset($errors['email'])): ?>
                            <div class="text-danger small"><?php echo htmlspecialchars($errors['email']); ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="login" class="form-label">Login</label>
                        <input type="text" class="form-control" id="login" name="login" 
                               value="<?php echo htmlspecialchars($old['login'] ?? ''); ?>" required>
                        <?php if (isset($errors['login'])): ?>
                            <div class="text-danger small"><?php echo htmlspecialchars($errors['login']); ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="mot_de_passe" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
                        <?php if (isset($errors['mot_de_passe'])): ?>
                            <div class="text-danger small"><?php echo htmlspecialchars($errors['mot_de_passe']); ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="mot_de_passe_confirm" class="form-label">Confirmer le mot de passe</label>
                        <input type="password" class="form-control" id="mot_de_passe_confirm" name="mot_de_passe_confirm" required>
                        <?php if (isset($errors['mot_de_passe_confirm'])): ?>
                            <div class="text-danger small"><?php echo htmlspecialchars($errors['mot_de_passe_confirm']); ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (isset($errors['general'])): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($errors['general']); ?></div>
                    <?php endif; ?>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-person-plus"></i> S'inscrire
                        </button>
                    </div>
                </form>
                
                <div class="text-center mt-3">
                    <p class="mb-0">Déjà un compte ? 
                        <a href="index.php?url=auth/login">Se connecter</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
