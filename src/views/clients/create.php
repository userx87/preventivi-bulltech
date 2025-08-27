<?php include 'src/views/layout/header.php'; ?>

<div class="main-content">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">Nuovo Cliente</h1>
                <p class="text-muted">Inserisci i dati del nuovo cliente</p>
            </div>
            <a href="index.php?page=clients" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Torna alla lista
            </a>
        </div>
    </div>

    <?php if (isset($error) && $error): ?>
        <div class="alert alert-danger"><?php echo sanitize($error); ?></div>
    <?php endif; ?>

    <div class="dashboard-card">
        <form method="post" action="index.php?page=clients&action=create" class="needs-validation" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Informazioni Azienda</h5>

                    <div class="mb-3">
                        <label for="company_name" class="form-label">Nome Azienda <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="company_name" name="company_name"
                               value="<?php echo sanitize($data['company_name'] ?? ''); ?>" required>
                        <div class="invalid-feedback">
                            Inserisci il nome dell'azienda
                        </div>
                        <?php if (isset($data['errors']['company_name'])): ?>
                            <div class="text-danger small"><?php echo sanitize($data['errors']['company_name']); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="contact_person" class="form-label">Referente <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="contact_person" name="contact_person"
                               value="<?php echo sanitize($data['contact_person'] ?? ''); ?>" required>
                        <div class="invalid-feedback">
                            Inserisci il nome del referente
                        </div>
                        <?php if (isset($data['errors']['contact_person'])): ?>
                            <div class="text-danger small"><?php echo sanitize($data['errors']['contact_person']); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?php echo sanitize($data['email'] ?? ''); ?>" required>
                        <div class="invalid-feedback">
                            Inserisci un indirizzo email valido
                        </div>
                        <?php if (isset($data['errors']['email'])): ?>
                            <div class="text-danger small"><?php echo sanitize($data['errors']['email']); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Telefono</label>
                        <input type="tel" class="form-control" id="phone" name="phone"
                               value="<?php echo sanitize($data['phone'] ?? ''); ?>">
                        <small class="form-text text-muted">Formato: +39 XXX XXX XXXX</small>
                        <?php if (isset($data['errors']['phone'])): ?>
                            <div class="text-danger small"><?php echo sanitize($data['errors']['phone']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <h5 class="mb-3">Indirizzo</h5>

                    <div class="mb-3">
                        <label for="address" class="form-label">Indirizzo</label>
                        <input type="text" class="form-control" id="address" name="address"
                               value="<?php echo sanitize($data['address'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="city" class="form-label">Città</label>
                        <input type="text" class="form-control" id="city" name="city"
                               value="<?php echo sanitize($data['city'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="postal_code" class="form-label">CAP</label>
                        <input type="text" class="form-control" id="postal_code" name="postal_code"
                               value="<?php echo sanitize($data['postal_code'] ?? ''); ?>" maxlength="5">
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Note</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"
                                  placeholder="Eventuali note aggiuntive..."><?php echo sanitize($data['notes'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <a href="index.php?page=clients" class="btn btn-secondary me-2">
                    <i class="fas fa-times"></i> Annulla
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Crea Cliente
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-format phone number
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.startsWith('39')) {
                value = '+' + value;
            } else if (value.length > 0 && !value.startsWith('+')) {
                value = '+39 ' + value;
            }

            // Format with spaces
            if (value.length > 4) {
                value = value.substring(0, 4) + ' ' +
                       value.substring(4, 7) + ' ' +
                       value.substring(7, 10) + ' ' +
                       value.substring(10);
            }

            e.target.value = value.trim();
        });
    }

    // Auto-uppercase company name
    const companyInput = document.getElementById('company_name');
    if (companyInput) {
        companyInput.addEventListener('input', function(e) {
            e.target.value = e.target.value.toUpperCase();
        });
    }
});
</script>

<?php include 'src/views/layout/footer.php'; ?>