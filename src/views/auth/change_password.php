<?php include 'src/views/layout/header.php'; ?>

<div class="main-content">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">Cambio Password</h1>
                <p class="text-muted">Modifica la tua password di accesso</p>
            </div>
            <a href="index.php?page=dashboard" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Torna alla dashboard
            </a>
        </div>
    </div>

    <?php if (isset($error) && $error): ?>
        <div class="alert alert-danger"><?php echo sanitize($error); ?></div>
    <?php endif; ?>

    <?php if (isset($success) && $success): ?>
        <div class="alert alert-success"><?php echo sanitize($success); ?></div>
    <?php endif; ?>

    <div class="dashboard-card">
        <form method="post" action="index.php?page=login&action=changePassword" class="needs-validation" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Cambio Password</h5>

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Password Attuale <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="current_password" name="current_password"
                               required autofocus>
                        <div class="invalid-feedback">
                            Inserisci la password attuale
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label">Nuova Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="new_password" name="new_password"
                               required minlength="<?php echo PASSWORD_MIN_LENGTH; ?>">
                        <div class="invalid-feedback">
                            La password deve essere di almeno <?php echo PASSWORD_MIN_LENGTH; ?> caratteri
                        </div>
                        <small class="form-text text-muted">
                            La password deve contenere almeno <?php echo PASSWORD_MIN_LENGTH; ?> caratteri
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Conferma Nuova Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                               required>
                        <div class="invalid-feedback">
                            Conferma la nuova password
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <h5 class="mb-3">Requisiti Password</h5>
                    <div class="alert alert-info">
                        <p><i class="fas fa-info-circle"></i> <strong>La nuova password deve:</strong></p>
                        <ul class="mb-0">
                            <li>Essere lunga almeno <?php echo PASSWORD_MIN_LENGTH; ?> caratteri</li>
                            <li>Essere diversa dalla password attuale</li>
                            <li>Essere inserita correttamente in entrambi i campi</li>
                        </ul>
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Attenzione:</strong> Dopo il cambio password, tutte le sessioni attive verranno invalidate.
                        Potresti dover effettuare nuovamente il login.
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <a href="index.php?page=dashboard" class="btn btn-secondary me-2">
                    <i class="fas fa-times"></i> Annulla
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Cambia Password
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password confirmation validation
    const newPassword = document.getElementById('new_password');
    const confirmPassword = document.getElementById('confirm_password');

    if (newPassword && confirmPassword) {
        confirmPassword.addEventListener('input', function() {
            if (this.value !== newPassword.value) {
                this.setCustomValidity('Le password non coincidono');
            } else {
                this.setCustomValidity('');
            }
        });

        newPassword.addEventListener('input', function() {
            if (confirmPassword.value && confirmPassword.value !== this.value) {
                confirmPassword.setCustomValidity('Le password non coincidono');
            } else {
                confirmPassword.setCustomValidity('');
            }
        });
    }
});
</script>

<?php include 'src/views/layout/footer.php'; ?>