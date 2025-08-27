-- Add more test data for load testing

-- Insert more clients (total: 50)
INSERT OR IGNORE INTO clients (company_name, contact_person, email, phone, address, city, postal_code, notes) VALUES
('TechStart Srl', 'Marco Verdi', 'marco@techstart.it', '+39 02 1234567', 'Via Milano 15', 'Milano', '20100', 'Cliente MSP Basic'),
('Innovate Spa', 'Sara Neri', 'sara@innovate.it', '+39 051 7654321', 'Viale Roma 8', 'Bologna', '40100', 'Cliente MSP Medium'),
('DigitalFlow Ltd', 'Luca Gialli', 'luca@digitalflow.it', '+39 010 9876543', 'Piazza Genova 12', 'Genova', '16100', 'Cliente MSP Premium'),
('CloudTech Solutions', 'Anna Rosa', 'anna@cloudtech.it', '+39 055 1122334', 'Via Firenze 25', 'Firenze', '50100', 'Cliente MSP Basic'),
('SmartBusiness Corp', 'Roberto Blu', 'roberto@smartbiz.it', '+39 041 5566778', 'Corso Venezia 30', 'Venezia', '30100', 'Cliente MSP Medium'),
('NextGen Systems', 'Elena Viola', 'elena@nextgen.it', '+39 091 3344556', 'Via Palermo 18', 'Palermo', '90100', 'Cliente MSP Premium'),
('FutureTech Labs', 'Davide Arancione', 'davide@futuretech.it', '+39 095 7788990', 'Piazza Catania 22', 'Catania', '95100', 'Cliente MSP Basic'),
('DataDrive Inc', 'Chiara Marrone', 'chiara@datadrive.it', '+39 081 2233445', 'Via Napoli 35', 'Napoli', '80100', 'Cliente MSP Medium'),
('NetSecure Pro', 'Fabio Celeste', 'fabio@netsecure.it', '+39 050 6677889', 'Corso Pisa 40', 'Pisa', '56100', 'Cliente MSP Premium'),
('WebFlow Agency', 'Giulia Azzurra', 'giulia@webflow.it', '+39 045 9900112', 'Via Verona 28', 'Verona', '37100', 'Cliente MSP Basic'),
('CodeMaster Dev', 'Simone Oro', 'simone@codemaster.it', '+39 049 3344556', 'Piazza Padova 15', 'Padova', '35100', 'Cliente MSP Medium'),
('SysAdmin Plus', 'Valeria Argento', 'valeria@sysadmin.it', '+39 042 6677889', 'Via Vicenza 33', 'Vicenza', '36100', 'Cliente MSP Premium'),
('ITGuardian', 'Andrea Bronzo', 'andrea@itguardian.it', '+39 043 9900112', 'Corso Udine 45', 'Udine', '33100', 'Cliente MSP Basic'),
('CyberShield Corp', 'Martina Platino', 'martina@cybershield.it', '+39 046 2233445', 'Via Trento 20', 'Trento', '38100', 'Cliente MSP Medium'),
('TechSupport Hub', 'Paolo Diamante', 'paolo@techsupport.it', '+39 047 5566778', 'Piazza Bolzano 10', 'Bolzano', '39100', 'Cliente MSP Premium');

-- Insert sample quotes for testing (20 quotes)
INSERT OR IGNORE INTO quotes (quote_number, client_id, msp_contract_id, total_monthly, total_annual, status, valid_until, notes, created_by) VALUES
('MSP-2025-001', 1, 1, 49.00, 588.00, 'accepted', '2025-02-26', 'Contratto Basic per Acme Corporation', 1),
('MSP-2025-002', 2, 2, 99.00, 1188.00, 'sent', '2025-02-28', 'Contratto Medium per Tech Solutions', 1),
('MSP-2025-003', 3, 3, 149.00, 1788.00, 'accepted', '2025-03-01', 'Contratto Premium per Digital Services', 1),
('MSP-2025-004', 4, 1, 49.00, 588.00, 'draft', '2025-02-26', 'Basic contract quote', 1),
('MSP-2025-005', 5, 2, 99.00, 1188.00, 'accepted', '2025-02-28', 'Medium contract with RMM', 1),
('MSP-2025-006', 6, 3, 149.00, 1788.00, 'sent', '2025-03-01', 'Premium support package', 1),
('MSP-2025-007', 7, 1, 49.00, 588.00, 'accepted', '2025-02-26', 'Basic MSP services', 1),
('MSP-2025-008', 8, 2, 99.00, 1188.00, 'draft', '2025-02-28', 'Medium with monitoring', 1),
('MSP-2025-009', 9, 3, 149.00, 1788.00, 'accepted', '2025-03-01', 'Full premium package', 1),
('MSP-2025-010', 10, 1, 49.00, 588.00, 'sent', '2025-02-26', 'Basic contract renewal', 1),
('MSP-2025-011', 11, 2, 99.00, 1188.00, 'accepted', '2025-02-28', 'Medium with backup', 1),
('MSP-2025-012', 12, 3, 149.00, 1788.00, 'draft', '2025-03-01', 'Premium enterprise', 1),
('MSP-2025-013', 13, 1, 49.00, 588.00, 'accepted', '2025-02-26', 'Basic support contract', 1),
('MSP-2025-014', 14, 2, 99.00, 1188.00, 'sent', '2025-02-28', 'Medium MSP package', 1),
('MSP-2025-015', 15, 3, 149.00, 1788.00, 'accepted', '2025-03-01', 'Premium with 24/7', 1),
('MSP-2025-016', 1, 2, 99.00, 1188.00, 'draft', '2025-03-05', 'Upgrade from Basic', 1),
('MSP-2025-017', 2, 3, 149.00, 1788.00, 'sent', '2025-03-10', 'Premium upgrade', 1),
('MSP-2025-018', 3, 1, 49.00, 588.00, 'accepted', '2025-03-15', 'Downgrade to Basic', 1),
('MSP-2025-019', 4, 2, 99.00, 1188.00, 'draft', '2025-03-20', 'Medium contract renewal', 1),
('MSP-2025-020', 5, 3, 149.00, 1788.00, 'sent', '2025-03-25', 'Premium renewal', 1),
('MSP-2025-023', 1, 2, 99.00, 1188.00, 'accepted', '2025-08-26', 'Test preventivo ID 23 per verifica robustezza', 1);

-- Insert quote devices for some quotes
INSERT OR IGNORE INTO quote_devices (quote_id, device_type_id, quantity, total_points) VALUES
(1, 1, 15, 225),
(1, 2, 2, 70),
(1, 3, 1, 40),
(2, 1, 25, 375),
(2, 2, 5, 175),
(2, 3, 2, 80),
(3, 1, 35, 525),
(3, 2, 8, 280),
(3, 3, 3, 120),
(4, 1, 10, 150),
(5, 1, 20, 300),
(5, 2, 3, 105),
(6, 1, 30, 450),
(6, 2, 6, 210),
(7, 1, 12, 180),
(8, 1, 18, 270),
(9, 1, 28, 420),
(9, 2, 4, 140),
(23, 1, 10, 150),
(23, 2, 5, 175);

-- Insert quote services for some quotes
INSERT OR IGNORE INTO quote_services (quote_id, service_id) VALUES
(1, 1),
(2, 1),
(2, 2),
(3, 1),
(3, 2),
(3, 3),
(4, 1),
(5, 1),
(5, 4),
(6, 1),
(6, 5),
(7, 1),
(8, 1),
(8, 2),
(9, 1),
(9, 6);

-- Insert hour packages for some quotes
INSERT OR IGNORE INTO quote_hour_packages (quote_id, hour_package_id) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 1),
(5, 2),
(6, 3),
(7, 1),
(8, 2),
(9, 4);