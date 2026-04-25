<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow">
            <div class="card-body">
                <h3 class="card-title text-center mb-4">
                    <i class="bi bi-box-arrow-in-right"></i> Connexion
                </h3>
                
                <form method="POST" action="index.php?url=auth/login">
                    <input type="hidden" name="csrf_token" value="<?php echo Session::generateCSRFToken(); ?>">
                    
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
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-box-arrow-in-right"></i> Se connecter
                        </button>
                    </div>
                </form>
                
                <div class="text-center mt-3">
                    <p class="mb-0">Pas encore de compte ? 
                        <a href="index.php?url=auth/register">S'inscrire</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
