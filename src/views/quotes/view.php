<?php
/**
 * Professional Quote View Template
 * Modern, responsive design for client presentation
 */
?>

<div class="main-content">
    <!-- Header Section -->
    <div class="quote-header-card">
        <div class="d-flex justify-content-between align-items-start flex-wrap">
            <div class="quote-title-section">
                <div class="quote-number-badge">
                    <span class="badge-number">#<?php echo htmlspecialchars($quote['quote_number']); ?></span>
                </div>
                <h1 class="quote-title">Preventivo Servizio MSP</h1>
                <p class="quote-subtitle">Soluzione completa per la gestione IT aziendale</p>
            </div>
            <div class="quote-actions-section">
                <div class="quote-status-display">
                    <span class="status-badge status-<?php echo strtolower($quote['status']); ?>">
                        <i class="fas fa-<?php
                            switch(strtolower($quote['status'])) {
                                case 'draft': echo 'edit'; break;
                                case 'sent': echo 'paper-plane'; break;
                                case 'accepted': echo 'check-circle'; break;
                                case 'rejected': echo 'times-circle'; break;
                                default: echo 'question-circle';
                            }
                        ?>"></i>
                        <?php echo htmlspecialchars($quote['status']); ?>
                    </span>
                </div>
                <div class="quote-action-buttons">
                    <button class="btn btn-light" onclick="window.print()">
                        <i class="fas fa-print"></i> Stampa
                    </button>
                    <button class="btn btn-success">
                        <i class="fas fa-download"></i> Scarica PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Summary Section -->
    <div class="quote-summary-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-chart-line"></i>
                Riepilogo Finanziario
            </h2>
        </div>
        <div class="financial-cards">
            <div class="financial-card monthly-card">
                <div class="financial-label">Costo Mensile</div>
                <div class="financial-amount"><?php echo number_format($quote['total_monthly'], 2, ',', ''); ?> €</div>
                <div class="financial-period">al mese</div>
            </div>
            <div class="financial-card annual-card">
                <div class="financial-label">Costo Annuale</div>
                <div class="financial-amount"><?php echo number_format($quote['total_annual'], 2, ',', ''); ?> €</div>
                <div class="financial-period">all'anno</div>
                <div class="text-success" style="font-size: 0.8rem; margin-top: 0.5rem;">
                    Risparmio: <?php echo number_format($quote['total_monthly'] * 12 - $quote['total_annual'], 2, ',', ''); ?> €
                </div>
            </div>
        </div>
    </div>

    <!-- Details Section -->
    <div class="quote-details-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-info-circle"></i>
                Dettagli Preventivo
            </h2>
        </div>
        <div class="details-grid">
            <div class="detail-row">
                <div class="detail-item">
                    <label class="detail-label">Data Creazione</label>
                    <div class="detail-value"><?php echo date('d/m/Y H:i', strtotime($quote['created_at'])); ?></div>
                </div>
                <div class="detail-item">
                    <label class="detail-label">Valido Fino</label>
                    <div class="detail-value"><?php echo $quote['valid_until'] ? date('d/m/Y', strtotime($quote['valid_until'])) : 'Non specificato'; ?></div>
                </div>
                <div class="detail-item">
                    <label class="detail-label">Stato</label>
                    <div class="detail-value">
                        <span class="badge bg-<?php
                            switch(strtolower($quote['status'])) {
                                case 'draft': echo 'secondary'; break;
                                case 'sent': echo 'warning'; break;
                                case 'accepted': echo 'success'; break;
                                case 'rejected': echo 'danger'; break;
                                default: echo 'secondary';
                            }
                        ?>">
                            <?php echo htmlspecialchars($quote['status']); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Client Information Section -->
    <div class="client-info-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-building"></i>
                Informazioni Cliente
            </h2>
        </div>
        <div class="client-card">
            <h3 class="client-name"><?php echo htmlspecialchars($quote['company_name']); ?></h3>
            <div class="client-details">
                <div class="client-detail-item">
                    <i class="fas fa-building"></i>
                    <span><?php echo htmlspecialchars($quote['company_name']); ?></span>
                </div>
                <?php if (!empty($quote['contact_person'])): ?>
                <div class="client-detail-item">
                    <i class="fas fa-user"></i>
                    <span><?php echo htmlspecialchars($quote['contact_person']); ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($quote['email'])): ?>
                <div class="client-detail-item">
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:<?php echo htmlspecialchars($quote['email']); ?>"><?php echo htmlspecialchars($quote['email']); ?></a>
                </div>
                <?php endif; ?>
                <?php if (!empty($quote['phone'])): ?>
                <div class="client-detail-item">
                    <i class="fas fa-phone"></i>
                    <span><?php echo htmlspecialchars($quote['phone']); ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Devices Section -->
    <?php if (!empty($devices)): ?>
    <div class="quote-devices-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-desktop"></i>
                Dispositivi Inclusi nel Servizio
            </h2>
        </div>
        <div class="devices-table-container">
            <table class="devices-table">
                <thead>
                    <tr>
                        <th>Dispositivo</th>
                        <th>Quantità</th>
                        <th>Punti per Unità</th>
                        <th>Totale Punti</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($devices as $device): ?>
                    <tr>
                        <td class="device-name"><?php echo htmlspecialchars($device['display_name'] ?? 'N/D'); ?></td>
                        <td><?php echo isset($device['quantity']) ? $device['quantity'] : 0; ?></td>
                        <td><?php echo isset($device['quantity']) && $device['quantity'] > 0 ? number_format((isset($device['total_points']) ? $device['total_points'] / $device['quantity'] : 0), 0) : 0; ?></td>
                        <td class="total-points"><?php echo isset($device['total_points']) ? number_format($device['total_points'], 0) : 0; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- Services Section -->
    <?php if (!empty($services)): ?>
    <div class="quote-services-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-tools"></i>
                Servizi Aggiuntivi
            </h2>
        </div>
        <div class="services-list">
            <?php foreach ($services as $service): ?>
            <div class="service-item">
                <div class="service-name"><?php echo htmlspecialchars($service['display_name'] ?? 'N/D'); ?></div>
                <div class="service-description"><?php echo htmlspecialchars($service['description'] ?? 'Nessuna descrizione'); ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Hours Section -->
    <?php if (!empty($hours)): ?>
    <div class="quote-hours-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-clock"></i>
                Pacchetto Ore di Supporto
            </h2>
        </div>
        <div class="hours-summary">
            <div class="hours-item">
                <span class="hours-label">Ore Incluse</span>
                <span class="hours-value"><?php echo isset($hours['hours']) ? $hours['hours'] : 0; ?> ore</span>
            </div>
            <div class="hours-item">
                <span class="hours-label">Sconto Applicato</span>
                <span class="hours-value discount"><?php echo isset($hours['discount_percentage']) ? $hours['discount_percentage'] : 0; ?>%</span>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Notes Section -->
    <?php if (!empty($quote['notes'])): ?>
    <div class="quote-notes-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-sticky-note"></i>
                Note e Osservazioni
            </h2>
        </div>
        <div class="notes-content">
            <?php echo nl2br(htmlspecialchars($quote['notes'])); ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Quick Actions Section -->
    <div class="quick-actions-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-bolt"></i>
                Azioni Rapide
            </h2>
        </div>
        <div class="action-buttons">
            <button class="action-btn btn-success">
                <i class="fas fa-paper-plane"></i>
                Invia al Cliente
            </button>
            <button class="action-btn btn-warning">
                <i class="fas fa-edit"></i>
                Modifica Preventivo
            </button>
            <button class="action-btn btn-secondary">
                <i class="fas fa-copy"></i>
                Duplica
            </button>
            <hr class="action-divider">
            <button class="action-btn btn-danger-outline">
                <i class="fas fa-trash"></i>
                Elimina
            </button>
            <button class="action-btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Torna alla Lista
            </button>
        </div>
    </div>
</div>

<!-- Custom CSS for quote-specific elements -->
<style>
.status-draft { background: rgba(108, 117, 125, 0.2); color: #6c757d; }
.status-sent { background: rgba(255, 193, 7, 0.2); color: #ffc107; }
.status-accepted { background: rgba(25, 135, 84, 0.2); color: #198754; }
.status-rejected { background: rgba(220, 53, 69, 0.2); color: #dc3545; }

@media print {
    .no-print { display: none !important; }
    .quote-header-card { box-shadow: none; border: 2px solid #2563eb; }
    .quote-summary-section,
    .quote-details-section,
    .quote-devices-section,
    .quote-services-section,
    .quote-hours-section,
    .quote-notes-section,
    .client-info-section { box-shadow: none; border: 1px solid #e9ecef; }
    body { background: white; }
    .quick-actions-section { display: none; }
}
</style>