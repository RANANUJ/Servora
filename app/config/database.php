
<?php

// Database configuration
// Local development uses XAMPP MariaDB by default.
// Production uses TiDB Cloud through environment variables.

$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '3306';
$dbname = getenv('DB_NAME') ?: 'servora_db';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';

// SSL certificate path for TiDB Cloud
$sslCa = getenv('DB_SSL_CA') ?: '';

try {

    // PDO connection options
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ];

    // Enable SSL when connecting to a remote database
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

    // Create database connection
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        $options
    );

} catch (Throwable $e) {

    // Log the actual error privately
    error_log('Servora database error: ' . $e->getMessage());

    // Display a general error message
    die('Database connection failed. Please try again later.');

}
