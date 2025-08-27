#!/bin/bash

# MSP Preventivi - Database Backup Script

BACKUP_DIR="./backups"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
DB_FILE="./database/msp_bulltech.db"
BACKUP_FILE="$BACKUP_DIR/msp_bulltech_$TIMESTAMP.db"

# Create backup directory if it doesn't exist
mkdir -p "$BACKUP_DIR"

# Check if database file exists
if [ ! -f "$DB_FILE" ]; then
    echo "Database file not found: $DB_FILE"
    exit 1
fi

# Create backup
cp "$DB_FILE" "$BACKUP_FILE"

# Verify backup
if [ $? -eq 0 ]; then
    echo "Backup created successfully: $BACKUP_FILE"

    # Compress backup
    gzip "$BACKUP_FILE"
    echo "Backup compressed: $BACKUP_FILE.gz"

    # Clean old backups (keep last 7 days)
    find "$BACKUP_DIR" -name "*.gz" -type f -mtime +7 -delete
    echo "Old backups cleaned up"

    # Log backup
    echo "$(date): Database backup completed - $BACKUP_FILE.gz" >> "$BACKUP_DIR/backup.log"
else
    echo "Backup failed!"
    exit 1
fi

echo "Backup process completed"