-- Initialize database with default data for Bulltech MSP System

-- Insert default admin user (password: admin123)
INSERT OR IGNORE INTO users (username, password, email, role) VALUES
('admin', '$2y$12$HueUsAItEP7ils41YMX7Nu3CoJijgiV02t3dZq7ZtMuoduGVuQY4G', 'admin@bulltech.it', 'admin');

-- Insert MSP Contracts
INSERT OR IGNORE INTO msp_contracts (name, display_name, description, monthly_price, included_interventions, sla_hours, features) VALUES
('basic', 'Bulltech-Basic Support', 'Servizio base di assistenza MSP', 49.00, 2, 4, '["2 interventi inclusi", "SLA 4h", "Assistenza remota", "Monitoraggio Firewall + Internet", "Backup monitoring", "Patch management base", "Alert critici", "Report mensili", "Consulenza strategica IT trimestrale", "RMM opzionale (+€3/dispositivo/mese)"]'),
('medium', 'Bulltech-Medium Support', 'Servizio intermedio di assistenza MSP', 99.00, 4, 4, '["4 interventi inclusi", "SLA 4h", "Tutto Basic Support +", "RMM obbligatorio su Client e Server (€3/dispositivo/mese)", "Priority support", "Ottimizzazione trimestrale"]'),
('premium', 'Bulltech-Premium Support', 'Servizio premium di assistenza MSP', 149.00, 6, 2, '["6 interventi inclusi", "SLA 1-2h", "Tutto Medium Support +", "Interventi emergenza inclusi", "Assistenza prioritaria 24/7"]');

-- Insert Device Types with points
INSERT OR IGNORE INTO device_types (name, display_name, points, description) VALUES
('PC', 'Client PC', 15, 'Personal Computer client'),
('Server', 'Server Virtuali', 35, 'Server virtuali'),
('Host', 'Host ESXi', 40, 'Host ESXi server'),
('NAS', 'NAS', 5, 'Network Attached Storage'),
('Firewall', 'Firewall', 10, 'Firewall appliance'),
('Switch', 'Switch', 10, 'Network switch'),
('WiFi', 'Impianto WiFi', 5, 'WiFi infrastructure');

-- Insert Additional Services
INSERT OR IGNORE INTO additional_services (name, display_name, description, monthly_price, category) VALUES
('office365', 'Office 365', 'Licenze e gestione Office 365', 15.00, 'Software'),
('bitdefender', 'Bitdefender', 'Antivirus Bitdefender con gestione centralizzata', 8.00, 'Security'),
('watchguard', 'Watchguard Firewall', 'Firewall Watchguard con supporto', 25.00, 'Security'),
('backup_advanced', 'Backup Avanzato', 'Soluzioni di backup enterprise', 20.00, 'Backup'),
('monitoring_advance', 'Monitoraggio Avanzato', 'Monitoraggio proattivo avanzato', 12.00, 'Monitoring'),
('voip_support', 'Supporto VoIP', 'Assistenza e gestione sistemi VoIP', 18.00, 'Communication');

-- Insert Hour Packages with discounts
INSERT OR IGNORE INTO hour_packages (hours, discount_percentage, description) VALUES
(10, 0, 'Pacchetto 10 ore - Nessuno sconto'),
(20, 5, 'Pacchetto 20 ore - 5% sconto'),
(30, 10, 'Pacchetto 30 ore - 10% sconto'),
(40, 15, 'Pacchetto 40 ore - 15% sconto'),
(50, 20, 'Pacchetto 50 ore - 20% sconto'),
(60, 25, 'Pacchetto 60 ore - 25% sconto'),
(80, 30, 'Pacchetto 80 ore - 30% sconto'),
(100, 35, 'Pacchetto 100 ore - 35% sconto');

-- Ensure all hour packages are active (in case of existing data)
UPDATE hour_packages SET is_active = 1 WHERE hours IN (10, 20, 30, 40, 50, 60, 80, 100);

-- Insert MSP Contract Features (normalized from JSON features)
INSERT OR IGNORE INTO msp_contract_features (msp_contract_id, feature_name) VALUES
-- Basic contract features (contract_id = 1)
(1, '2 interventi inclusi'),
(1, 'SLA 4h'),
(1, 'Assistenza remota'),
(1, 'Monitoraggio Firewall + Internet'),
(1, 'Backup monitoring'),
(1, 'Patch management base'),
(1, 'Alert critici'),
(1, 'Report mensili'),
(1, 'Consulenza strategica IT trimestrale'),
(1, 'RMM opzionale (+€3/dispositivo/mese)'),
-- Medium contract features (contract_id = 2)
(2, '4 interventi inclusi'),
(2, 'SLA 4h'),
(2, 'Tutto Basic Support +'),
(2, 'RMM obbligatorio su Client e Server (€3/dispositivo/mese)'),
(2, 'Priority support'),
(2, 'Ottimizzazione trimestrale'),
-- Premium contract features (contract_id = 3)
(3, '6 interventi inclusi'),
(3, 'SLA 1-2h'),
(3, 'Tutto Medium Support +'),
(3, 'Interventi emergenza inclusi'),
(3, 'Assistenza prioritaria 24/7');

-- Insert sample clients for testing
INSERT OR IGNORE INTO clients (company_name, contact_person, email, phone, address, city, postal_code) VALUES
('Acme Corporation', 'Mario Rossi', 'mario.rossi@acme.it', '+39 039 123456', 'Via Roma 10', 'Monza', '20900'),
('Tech Solutions Srl', 'Laura Bianchi', 'laura@techsolutions.it', '+39 039 654321', 'Piazza Duomo 5', 'Vimercate', '20871'),
('Digital Services Spa', 'Giuseppe Verdi', 'giuseppe@digitalservices.it', '+39 02 987654', 'Corso Italia 25', 'Milano', '20100');