
<?php

// Database configuration.
// Local development uses XAMPP MariaDB.
// Production uses TiDB Cloud environment variables.

$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '3306';
$dbname = getenv('DB_NAME') ?: 'servora_db';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';

// SSL certificate path for TiDB Cloud.
$sslCa = getenv('DB_SSL_CA') ?: '';

// PDO connection options.
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];

// Enable SSL for remote database connections.
if ($host !== 'localhost' && $host !== '127.0.0.1') {

    if ($sslCa === '' || !is_file($sslCa)) {
        throw new RuntimeException(
            'Database SSL certificate is missing or invalid.'
        );
    }

    $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;

    if (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
    }
}

// Establish database connection.
// Any failure is handled by the global exception handler.
$pdo = new PDO(
    "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
    $username,
    $password,
    $options
);
