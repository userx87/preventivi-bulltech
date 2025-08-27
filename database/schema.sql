-- MSP Preventivi Database Schema for Bulltech Informatica Srl
-- SQLite Database Schema

-- Users table for authentication
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE,
    role VARCHAR(20) DEFAULT 'admin',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Clients table for customer information
CREATE TABLE IF NOT EXISTS clients (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    company_name VARCHAR(100) NOT NULL,
    contact_person VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(50),
    postal_code VARCHAR(10),
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- MSP Contracts table
CREATE TABLE IF NOT EXISTS msp_contracts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(50) NOT NULL,
    display_name VARCHAR(100) NOT NULL,
    description TEXT,
    monthly_price DECIMAL(10,2) NOT NULL,
    included_interventions INTEGER DEFAULT 0,
    sla_hours INTEGER DEFAULT 4,
    features TEXT, -- JSON array of features
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Device Types table
CREATE TABLE IF NOT EXISTS device_types (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(50) NOT NULL,
    display_name VARCHAR(100) NOT NULL,
    points INTEGER NOT NULL,
    description TEXT,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Additional Services table
CREATE TABLE IF NOT EXISTS additional_services (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) NOT NULL,
    display_name VARCHAR(150) NOT NULL,
    description TEXT,
    monthly_price DECIMAL(10,2) NOT NULL,
    category VARCHAR(50), -- Office365, Security, Backup, etc.
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Hour Packages table
CREATE TABLE IF NOT EXISTS hour_packages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    hours INTEGER NOT NULL,
    discount_percentage DECIMAL(5,2) DEFAULT 0,
    description TEXT,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- MSP Contract Features table (normalized features for contracts)
CREATE TABLE IF NOT EXISTS msp_contract_features (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    msp_contract_id INTEGER NOT NULL,
    feature_name VARCHAR(255) NOT NULL,
    feature_description TEXT,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (msp_contract_id) REFERENCES msp_contracts(id) ON DELETE CASCADE
);

-- Quotes (Preventivi) table
CREATE TABLE IF NOT EXISTS quotes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    quote_number VARCHAR(20) UNIQUE NOT NULL,
    client_id INTEGER NOT NULL,
    msp_contract_id INTEGER,
    total_monthly DECIMAL(10,2) DEFAULT 0,
    total_annual DECIMAL(10,2) DEFAULT 0,
    status VARCHAR(20) DEFAULT 'draft', -- draft, sent, accepted, rejected
    valid_until DATE,
    notes TEXT,
    created_by INTEGER,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id),
    FOREIGN KEY (msp_contract_id) REFERENCES msp_contracts(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Quote Devices table (many-to-many relationship)
CREATE TABLE IF NOT EXISTS quote_devices (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    quote_id INTEGER NOT NULL,
    device_type_id INTEGER NOT NULL,
    quantity INTEGER NOT NULL DEFAULT 1,
    total_points INTEGER NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (quote_id) REFERENCES quotes(id) ON DELETE CASCADE,
    FOREIGN KEY (device_type_id) REFERENCES device_types(id)
);

-- Quote Services table (many-to-many relationship)
CREATE TABLE IF NOT EXISTS quote_services (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    quote_id INTEGER NOT NULL,
    service_id INTEGER NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (quote_id) REFERENCES quotes(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES additional_services(id)
);

-- Quote Hour Packages table (many-to-many relationship)
CREATE TABLE IF NOT EXISTS quote_hour_packages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    quote_id INTEGER NOT NULL,
    hour_package_id INTEGER NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (quote_id) REFERENCES quotes(id) ON DELETE CASCADE,
    FOREIGN KEY (hour_package_id) REFERENCES hour_packages(id)
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_quotes_client_id ON quotes(client_id);
CREATE INDEX IF NOT EXISTS idx_quotes_status ON quotes(status);
CREATE INDEX IF NOT EXISTS idx_quotes_created_at ON quotes(created_at);
CREATE INDEX IF NOT EXISTS idx_quotes_created_by ON quotes(created_by);
CREATE INDEX IF NOT EXISTS idx_clients_company_name ON clients(company_name);
CREATE INDEX IF NOT EXISTS idx_clients_contact_person ON clients(contact_person);
CREATE INDEX IF NOT EXISTS idx_clients_email ON clients(email);
CREATE INDEX IF NOT EXISTS idx_clients_created_at ON clients(created_at);
CREATE INDEX IF NOT EXISTS idx_quote_devices_quote_id ON quote_devices(quote_id);
CREATE INDEX IF NOT EXISTS idx_quote_services_quote_id ON quote_services(quote_id);
CREATE INDEX IF NOT EXISTS idx_quote_hour_packages_quote_id ON quote_hour_packages(quote_id);
CREATE INDEX IF NOT EXISTS idx_users_username ON users(username);
CREATE INDEX IF NOT EXISTS idx_users_email ON users(email);
CREATE INDEX IF NOT EXISTS idx_msp_contracts_active ON msp_contracts(is_active);
CREATE INDEX IF NOT EXISTS idx_device_types_active ON device_types(is_active);
CREATE INDEX IF NOT EXISTS idx_additional_services_active ON additional_services(is_active);
CREATE INDEX IF NOT EXISTS idx_hour_packages_active ON hour_packages(is_active);
CREATE INDEX IF NOT EXISTS idx_msp_contract_features_contract_id ON msp_contract_features(msp_contract_id);
CREATE INDEX IF NOT EXISTS idx_msp_contract_features_active ON msp_contract_features(is_active);