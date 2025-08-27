<?php include 'src/views/layout/header.php'; ?>

<div class="main-content">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">Gestione Preventivi</h1>
                <p class="text-muted">Visualizza e gestisci tutti i preventivi MSP</p>
            </div>
            <a href="index.php?page=wizard" class="btn btn-success">
                <i class="fas fa-plus"></i> Nuovo Preventivo
            </a>
        </div>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success"><?php echo sanitize($_GET['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?php echo sanitize($_GET['error']); ?></div>
    <?php endif; ?>

    <!-- Search and Filters -->
    <div class="dashboard-card mb-4">
        <form method="get" action="index.php">
            <input type="hidden" name="page" value="quotes">
            <div class="row">
                <div class="col-md-4">
                    <label for="search" class="form-label">Cerca preventivo</label>
                    <input type="text" class="form-control" id="search" name="search"
                           placeholder="Numero preventivo o cliente..."
                           value="<?php echo sanitize($search ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Stato</label>
                    <select class="form-control" id="status" name="status">
                        <option value="">Tutti gli stati</option>
                        <option value="draft" <?php echo ($status ?? '') === 'draft' ? 'selected' : ''; ?>>Bozza</option>
                        <option value="sent" <?php echo ($status ?? '') === 'sent' ? 'selected' : ''; ?>>Inviato</option>
                        <option value="accepted" <?php echo ($status ?? '') === 'accepted' ? 'selected' : ''; ?>>Accettato</option>
                        <option value="rejected" <?php echo ($status ?? '') === 'rejected' ? 'selected' : ''; ?>>Rifiutato</option>
                    </select>
                </div>
                <div class="col-md-5 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary me-2">
                        <i class="fas fa-search"></i> Cerca
                    </button>
                    <?php if (!empty($search) || !empty($status)): ?>
                        <a href="index.php?page=quotes" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-times"></i> Cancella
                        </a>
                    <?php endif; ?>
                    <a href="index.php?page=wizard" class="btn btn-success">
                        <i class="fas fa-plus"></i> Nuovo
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Quotes Table -->
    <div class="dashboard-card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Numero</th>
                        <th>Cliente</th>
                        <th>Contratto MSP</th>
                        <th>Importo Mensile</th>
                        <th>Stato</th>
                        <th>Valido fino</th>
                        <th>Data Creazione</th>
                        <th>Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($quotes)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-file-invoice fa-2x mb-2"></i>
                                    <p>Nessun preventivo trovato</p>
                                    <?php if (!empty($search) || !empty($status)): ?>
                                        <p>Riprova con una ricerca diversa</p>
                                    <?php else: ?>
                                        <a href="index.php?page=wizard" class="btn btn-success">
                                            Crea il primo preventivo
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($quotes as $quote): ?>
                            <tr>
                                <td>
                                    <strong><?php echo sanitize($quote['quote_number']); ?></strong>
                                </td>
                                <td><?php echo sanitize($quote['company_name']); ?></td>
                                <td>
                                    <?php if ($quote['msp_contract_id']): ?>
                                        <?php
                                        $contract = dbFetch("SELECT display_name FROM msp_contracts WHERE id = ?", [$quote['msp_contract_id']]);
                                        echo sanitize($contract ? $contract['display_name'] : 'N/A');
                                        ?>
                                    <?php else: ?>
                                        <span class="text-muted">Nessuno</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo formatCurrency($quote['total_monthly']); ?></td>
                                <td>
                                    <span class="badge bg-<?php
                                        echo match($quote['status']) {
                                            'draft' => 'secondary',
                                            'sent' => 'warning',
                                            'accepted' => 'success',
                                            'rejected' => 'danger',
                                            default => 'secondary'
                                        };
                                    ?>">
                                        <?php echo match($quote['status']) {
                                            'draft' => 'Bozza',
                                            'sent' => 'Inviato',
                                            'accepted' => 'Accettato',
                                            'rejected' => 'Rifiutato',
                                            default => 'Sconosciuto'
                                        }; ?>
                                    </span>
                                </td>
                                <td><?php echo formatDate($quote['valid_until']); ?></td>
                                <td><?php echo formatDate($quote['created_at']); ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="index.php?page=quotes&action=view&id=<?php echo $quote['id']; ?>"
                                           class="btn btn-outline-info" title="Visualizza">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="index.php?page=quotes&action=edit&id=<?php echo $quote['id']; ?>"
                                           class="btn btn-outline-primary" title="Modifica">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="index.php?page=quotes&action=delete&id=<?php echo $quote['id']; ?>"
                                           class="btn btn-outline-danger"
                                           onclick="return confirm('Sei sicuro di voler eliminare questo preventivo?')"
                                           title="Elimina">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="d-flex justify-content-center mt-4">
                <nav aria-label="Quote pagination">
                    <ul class="pagination">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=quotes&page_num=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($status) ? '&status=' . urlencode($status) : ''; ?>">
                                    Precedente
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=quotes&page_num=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($status) ? '&status=' . urlencode($status) : ''; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=quotes&page_num=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($status) ? '&status=' . urlencode($status) : ''; ?>">
                                    Successivo
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'src/views/layout/footer.php'; ?>