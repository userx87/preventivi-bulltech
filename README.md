# MSP Preventivi - Bulltech Informatica Srl

Sistema completo di gestione preventivi per servizi MSP (Managed Service Provider).

## 🚀 Avvio Rapido con Docker

### Prerequisiti
- Docker e Docker Compose installati

### Avvio del Sistema
```bash
# Clona il repository
git clone <repository-url>
cd msp-preventivi

# Avvia con Docker Compose
docker-compose up -d

# Il sistema sarà disponibile su http://localhost:8080
```

### Credenziali di Accesso
- **Username**: admin
- **Password**: admin123

## 🏗️ Installazione Tradizionale

### Prerequisiti
- PHP 8.1 o superiore
- SQLite3
- Web server (Apache/Nginx)

### Installazione
```bash
# Clona il repository
git clone <repository-url>
cd msp-preventivi

# Installa dipendenze e configura
php install.php

# Avvia il server web
php -S localhost:8000
```

## 📋 Funzionalità Principali

### 👥 Gestione Clienti
- Creazione e modifica clienti
- Ricerca e filtri avanzati
- Storico preventivi per cliente

### 🧙‍♂️ Wizard Creazione Preventivi
- **Step 1**: Selezione cliente
- **Step 2**: Scelta contratto MSP (Basic/Medium/Premium)
- **Step 3**: Configurazione dispositivi con calcolo punti
- **Step 4**: Servizi aggiuntivi per categoria
- **Step 5**: Riepilogo costi e conferma

### 📊 Dashboard
- Statistiche in tempo reale
- Elenco clienti e preventivi recenti
- Metriche di performance MSP

### 🎯 Sistema MSP
- **Contratti**: Basic (€49), Medium (€99), Premium (€149)
- **Punti Dispositivi**: PC(15), Server(35), Host(40), etc.
- **Servizi per Categoria**: Software, Security, Backup, Monitoring, Communication
- **Calcolo Automatico**: Costi RMM, sconti, totali mensili/annuali

## 🗄️ Struttura Database

### Tabelle Principali
- `users` - Utenti e autenticazione
- `clients` - Anagrafica clienti
- `quotes` - Preventivi generati
- `msp_contracts` - Contratti MSP disponibili
- `device_types` - Tipi dispositivi con punti
- `additional_services` - Servizi aggiuntivi per categoria
- `hour_packages` - Pacchetti ore con sconti

## 🐳 Docker Commands

```bash
# Build dell'immagine
docker-compose build

# Avvio del sistema
docker-compose up -d

# Visualizzazione logs
docker-compose logs -f

# Arresto del sistema
docker-compose down

# Accesso al database (strumento opzionale)
docker-compose --profile tools up sqlite-browser
# Disponibile su http://localhost:8081
```

## 🔧 Configurazione

### File di Configurazione
- `config/config.php` - Impostazioni generali
- `config/error_config.php` - Gestione errori e logging

### Database
- File: `database/msp_bulltech.db`
- Schema: `database/schema.sql`
- Dati iniziali: `database/init.sql`

## 📊 Logs e Monitoraggio

- **Error Logs**: `logs/php_errors.log`
- **Server Logs**: `logs/server.log`
- **Activity Logs**: `logs/activity.log`

## 🔒 Sicurezza

- Password hash con bcrypt
- Validazione input e sanitizzazione
- Protezione CSRF
- Logging attività utenti

## 🚀 Deploy in Produzione

### Configurazioni Disponibili

#### Ambiente di Sviluppo
```bash
# Avvio semplice
docker-compose up -d

# Con strumenti di sviluppo
docker-compose --profile tools up -d
```

#### Ambiente di Produzione Ottimizzato
```bash
# Build e avvio produzione con risorse ottimizzate
docker-compose -f docker-compose.yml -f docker-compose.prod.yml up -d

# Avvio servizio backup automatico
docker-compose -f docker-compose.yml -f docker-compose.prod.yml --profile backup up -d
```

#### Ambiente con Reverse Proxy e SSL
```bash
# Configurazione completa con Nginx, SSL e rate limiting
docker-compose -f docker-compose.yml -f docker-compose.nginx.yml up -d

# Setup SSL con Let's Encrypt
docker-compose -f docker-compose.yml -f docker-compose.nginx.yml --profile ssl run --rm certbot certonly --webroot --webroot-path /var/www/certbot --email your-email@example.com -d your-domain.com
```

### Sicurezza e Monitoraggio

#### Rate Limiting
- Configurato in `.htaccess` per limitare richieste API
- Nginx fornisce rate limiting avanzato per produzione
- Protezione anti-brute force per login

#### Monitoraggio
- Health checks integrati nei container
- Logging strutturato per metriche e sicurezza
- Monitoraggio performance delle query database
- Tracking attività utenti

#### Backup Automatico
```bash
# Backup manuale
make backup

# Setup backup giornaliero
make backup-daily

# Backup integrato in produzione
docker-compose -f docker-compose.prod.yml --profile backup up -d
```

### Ottimizzazioni Production-Ready

#### Container Security
- Utente non-root per sicurezza
- Health checks automatici
- Resource limits configurati
- Cache ottimizzato per ridurre dimensione immagine

#### Performance
- PHP ottimizzato per produzione
- Nginx come reverse proxy con caching
- Database con backup automatico
- Logging efficiente senza impatto performance

### Senza Docker
```bash
# Configura web server per servire la directory root
# Assicurati che .htaccess sia abilitato
# Configura SSL/TLS per sicurezza
# Setup cron job per backup: 0 2 * * * /path/to/project/backup.sh
```

## 📞 Supporto

Per supporto tecnico o segnalazione bug:
- Crea una issue su GitHub
- Contatta il team sviluppo

## 📄 Licenza

Sistema MSP Preventivi - Bulltech Informatica Srl
Tutti i diritti riservati.