<?php
function getPDO() {
    $dbPort = isset($_ENV['DB_PORT']) ? $_ENV['DB_PORT'] : 3306;
    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;port=%s;charset=utf8mb4',
        $_ENV['DB_HOST'], $_ENV['DB_DATABASE'], $dbPort
    );

    return new PDO($dsn, $_ENV['DB_USERNAME'], $_ENV['DB_PASSWORD'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}
