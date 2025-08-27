            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="src/js/min/custom.min.js"></script>

    <!-- Footer -->
    <footer class="bg-dark text-light mt-5">
        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://via.placeholder.com/40x40/2563eb/ffffff?text=B" alt="Bulltech Logo" class="me-3 rounded" style="width: 40px; height: 40px;">
                        <div>
                            <h5 class="mb-0 text-white">Bulltech Informatica Srl</h5>
                            <small class="text-muted">MSP Preventivi v<?php echo APP_VERSION; ?></small>
                        </div>
                    </div>
                    <p class="mb-2">Soluzioni IT complete per aziende moderne. Gestione infrastrutture, sicurezza informatica e supporto tecnico specializzato.</p>
                </div>
                <div class="col-lg-4 col-md-6 mb-3">
                    <h6 class="text-white mb-3">Contatti</h6>
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                        <small><?php echo COMPANY_ADDRESS ?? 'Via Roma 123, Milano'; ?></small>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-phone me-2 text-primary"></i>
                        <small><a href="tel:+390212345678" class="text-light text-decoration-none">+39 02 1234 5678</a></small>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-envelope me-2 text-primary"></i>
                        <small><a href="mailto:info@bulltech.it" class="text-light text-decoration-none">info@bulltech.it</a></small>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-globe me-2 text-primary"></i>
                        <small><a href="http://<?php echo COMPANY_WEBSITE ?? 'www.bulltech.it'; ?>" target="_blank" class="text-light text-decoration-none"><?php echo COMPANY_WEBSITE ?? 'www.bulltech.it'; ?></a></small>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h6 class="text-white mb-3">Servizi</h6>
                    <div class="row">
                        <div class="col-6">
                            <small class="d-block mb-1">• Monitoraggio Server</small>
                            <small class="d-block mb-1">• Backup & Recovery</small>
                            <small class="d-block mb-1">• Sicurezza Informatica</small>
                        </div>
                        <div class="col-6">
                            <small class="d-block mb-1">• Supporto Remoto</small>
                            <small class="d-block mb-1">• Consulenza IT</small>
                            <small class="d-block mb-1">• Manutenzione</small>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-3" style="border-color: rgba(255,255,255,0.1);">
            <div class="row">
                <div class="col-md-6">
                    <small class="text-muted">
                        &copy; 2024 Bulltech Informatica Srl - Tutti i diritti riservati
                    </small>
                </div>
                <div class="col-md-6 text-md-end">
                    <small class="text-muted">
                        P.IVA: 12345678901 | <a href="#" class="text-light text-decoration-none">Privacy Policy</a> | <a href="#" class="text-light text-decoration-none">Termini di Servizio</a>
                    </small>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>