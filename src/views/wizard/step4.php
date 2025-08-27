<?php include 'src/views/layout/header.php'; ?>

<div class="main-content">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">Nuovo Preventivo MSP</h1>
                <p class="text-muted">Step 4 di 6: Servizi Aggiuntivi</p>
            </div>
            <a href="index.php?page=wizard&action=cancel" class="btn btn-secondary">
                <i class="fas fa-times"></i> Annulla
            </a>
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="wizard-container">
        <div class="wizard-progress">
            <div class="wizard-step completed" data-step="1">
                <div class="wizard-step-circle">1</div>
                <div class="wizard-step-label">Cliente</div>
            </div>
            <div class="wizard-step completed" data-step="2">
                <div class="wizard-step-circle">2</div>
                <div class="wizard-step-label">Contratto</div>
            </div>
            <div class="wizard-step completed" data-step="3">
                <div class="wizard-step-circle">3</div>
                <div class="wizard-step-label">Dispositivi</div>
            </div>
            <div class="wizard-step active" data-step="4">
                <div class="wizard-step-circle">4</div>
                <div class="wizard-step-label">Servizi</div>
            </div>
            <div class="wizard-step" data-step="5">
                <div class="wizard-step-circle">5</div>
                <div class="wizard-step-label">Pacchetto Ore</div>
            </div>
            <div class="wizard-step" data-step="6">
                <div class="wizard-step-circle">6</div>
                <div class="wizard-step-label">Riepilogo</div>
            </div>
        </div>

        <!-- Step Content -->
        <div class="dashboard-card">
            <form method="post" action="index.php?page=wizard&action=next">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <div class="row">
                    <div class="col-12">
                        <h5 class="mb-4">Seleziona Servizi Aggiuntivi</h5>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Servizi Opzionali:</strong> Questi servizi possono essere aggiunti al contratto MSP base per estendere le funzionalità.
                        </div>

                        <!-- Services by Category -->
                        <?php
                        $categories = [];
                        foreach ($services as $service) {
                            $categories[$service['category']][] = $service;
                        }
                        ?>

                        <?php foreach ($categories as $category => $categoryServices): ?>
                            <div class="service-category mb-5">
                                <h6 class="mb-3">
                                    <i class="fas fa-<?php
                                        echo match($category) {
                                            'Software' => 'laptop-code',
                                            'Security' => 'shield-alt',
                                            'Backup' => 'hdd',
                                            'Monitoring' => 'chart-line',
                                            'Communication' => 'phone',
                                            default => 'cog'
                                        };
                                    ?>"></i>
                                    <?php echo sanitize($category); ?>
                                </h6>

                                <div class="row">
                                    <?php foreach ($categoryServices as $service): ?>
                                        <div class="col-md-6 mb-3">
                                            <div class="service-item border rounded p-3 <?php echo in_array($service['id'], $wizard_data['services']) ? 'border-primary bg-light' : ''; ?>">
                                                <div class="form-check">
                                                    <input class="form-check-input service-checkbox" type="checkbox"
                                                           name="service_<?php echo $service['id']; ?>"
                                                           value="1" id="service_<?php echo $service['id']; ?>"
                                                           <?php echo in_array($service['id'], $wizard_data['services']) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label w-100" for="service_<?php echo $service['id']; ?>">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div class="flex-grow-1">
                                                                <strong><?php echo sanitize($service['display_name']); ?></strong>
                                                                <br>
                                                                <small class="text-muted"><?php echo sanitize($service['description']); ?></small>
                                                            </div>
                                                            <div class="ms-3">
                                                                <span class="badge bg-success"><?php echo formatCurrency($service['monthly_price']); ?>/mese</span>
                                                            </div>
                                                        </div>
                                                    </label>
                                                    <div class="license-input mt-2" id="license_input_<?php echo $service['id']; ?>" style="display: none;">
                                                        <label for="licenses_<?php echo $service['id']; ?>" class="form-label">Numero di licenze:</label>
                                                        <input type="number" class="form-control" name="licenses_<?php echo $service['id']; ?>" id="licenses_<?php echo $service['id']; ?>" value="1" min="1" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="index.php?page=wizard&action=previous" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Indietro
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-arrow-right"></i> Avanti
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const serviceCheckboxes = document.querySelectorAll('.service-checkbox');
    const serviceItems = document.querySelectorAll('.service-item');

    // Highlight selected services and show/hide license inputs
    serviceCheckboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            const serviceItem = this.closest('.service-item');
            const serviceId = this.name.replace('service_', '');
            const licenseInput = document.getElementById('license_input_' + serviceId);

            if (this.checked) {
                serviceItem.classList.add('border-primary', 'bg-light');
                if (licenseInput) {
                    licenseInput.style.display = 'block';
                }
            } else {
                serviceItem.classList.remove('border-primary', 'bg-light');
                if (licenseInput) {
                    licenseInput.style.display = 'none';
                }
            }
        });
    });

    // Show license inputs for pre-selected services on page load
    serviceCheckboxes.forEach(function(checkbox) {
        if (checkbox.checked) {
            const licenseInput = document.getElementById('license_input_' + checkbox.name.replace('service_', ''));
            if (licenseInput) {
                licenseInput.style.display = 'block';
            }
        }
    });

    // Service search functionality
    const searchInput = document.createElement('input');
    searchInput.type = 'text';
    searchInput.className = 'form-control mb-3';
    searchInput.placeholder = 'Cerca servizi...';

    const formContainer = document.querySelector('.dashboard-card .col-12');
    formContainer.insertBefore(searchInput, formContainer.querySelector('h5').nextSibling);

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();

        serviceItems.forEach(function(item) {
            const serviceName = item.querySelector('strong').textContent.toLowerCase();
            const serviceDesc = item.querySelector('.text-muted').textContent.toLowerCase();

            if (serviceName.includes(searchTerm) || serviceDesc.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });
});
</script>

<?php include 'src/views/layout/footer.php'; ?>