<?php
/**
 * MSP Preventivi - Installation Script
 * Bulltech Informatica Srl
 */

echo "<h1>Installazione Sistema MSP Preventivi</h1>";
echo "<p>Bulltech Informatica Srl - " . date('d/m/Y H:i:s') . "</p><hr>";

// Check if already installed
if (file_exists('database/msp_bulltech.db')) {
    echo "<div style='color: orange; background: #fff3cd; padding: 10px; border: 1px solid #ffeaa7; border-radius: 5px; margin: 10px 0;'>";
    echo "<strong>Attenzione:</strong> Il database sembra già esistente. Se vuoi reinstallare, elimina il file <code>database/msp_bulltech.db</code> prima.";
    echo "</div>";
    exit;
}

// Check PHP version
if (version_compare(PHP_VERSION, '7.4.0', '<')) {
    die("<div style='color: red; background: #f8d7da; padding: 10px; border: 1px solid #f5c6cb; border-radius: 5px; margin: 10px 0;'>Errore: PHP 7.4 o superiore richiesto. Versione attuale: " . PHP_VERSION . "</div>");
}

// Check if SQLite is available
if (!extension_loaded('pdo_sqlite')) {
    die("<div style='color: red; background: #f8d7da; padding: 10px; border: 1px solid #f5c6cb; border-radius: 5px; margin: 10px 0;'>Errore: Estensione PDO SQLite non disponibile.</div>");
}

// Check if database directory exists
if (!is_dir('database')) {
    mkdir('database', 0755, true);
    echo "<p>✓ Creata directory database</p>";
}

try {
    // Create database connection
    $pdo = new PDO('sqlite:database/msp_bulltech.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Enable foreign keys
    $pdo->exec('PRAGMA foreign_keys = ON');

    echo "<p>✓ Database creato con successo</p>";

    // Read and execute schema
    $schema = file_get_contents('database/schema.sql');
    $pdo->exec($schema);
    echo "<p>✓ Schema database creato</p>";

    // Read and execute initial data
    $init = file_get_contents('database/init.sql');
    $pdo->exec($init);
    echo "<p>✓ Dati iniziali inseriti</p>";

    // Create logs directory
    if (!is_dir('logs')) {
        mkdir('logs', 0755, true);
        echo "<p>✓ Directory logs creata</p>";
    }

    // Set permissions
    chmod('database/msp_bulltech.db', 0666);
    chmod('database', 0755);

    echo "<hr>";
    echo "<div style='color: green; background: #d4edda; padding: 15px; border: 1px solid #c3e6cb; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3>✓ Installazione completata con successo!</h3>";
    echo "<p>Il sistema MSP Preventivi è ora pronto per l'uso.</p>";
    echo "<p><strong>Credenziali di accesso:</strong></p>";
    echo "<ul>";
    echo "<li><strong>Username:</strong> admin</li>";
    echo "<li><strong>Password:</strong> admin123</li>";
    echo "</ul>";
    echo "<p><a href='index.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Vai al sistema</a></p>";
    echo "</div>";

    // Create .htaccess for security
    $htaccess = "Options -Indexes\n";
    $htaccess .= "RewriteEngine On\n";
    $htaccess .= "RewriteCond %{REQUEST_FILENAME} !-f\n";
    $htaccess .= "RewriteCond %{REQUEST_FILENAME} !-d\n";
    $htaccess .= "RewriteRule ^(.*)$ index.php [QSA,L]\n";
    file_put_contents('.htaccess', $htaccess);

    echo "<p>✓ File .htaccess creato per la sicurezza</p>";

} catch (Exception $e) {
    echo "<div style='color: red; background: #f8d7da; padding: 10px; border: 1px solid #f5c6cb; border-radius: 5px; margin: 10px 0;'>";
    echo "<strong>Errore durante l'installazione:</strong><br>";
    echo $e->getMessage();
    echo "</div>";

    // Clean up on error
    if (file_exists('database/msp_bulltech.db')) {
        unlink('database/msp_bulltech.db');
    }
}
?>