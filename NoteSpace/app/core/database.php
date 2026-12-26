<?php

declare(strict_types=1);

// Open one PDO connection using the settings kept in the private config file.
// Keeping this function small makes database setup easy to find and understand.
function getDatabaseConnection(): PDO
{
    $databaseSettings = require __DIR__ . '/../config/database.php';

    try {
        $connection = new PDO(
            'mysql:host=' . $databaseSettings['host']
                . ';dbname=' . $databaseSettings['database']
                . ';charset=utf8mb4',
            $databaseSettings['username'],
            $databaseSettings['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        // PDO will report database problems as exceptions.
        $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return $connection;
    } catch (PDOException $exception) {
        // Log technical details for the developer without showing credentials
        // or database error details to a visitor.
        error_log($exception->getMessage());
        throw new RuntimeException('Could not connect to the database.', 0, $exception);
    }
}
