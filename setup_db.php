<?php
require_once __DIR__ . '/config/database.php';

try {
    $sql = file_get_contents(__DIR__ . '/database/schema.sql');

    // PDO can execute multiple statements if configured, but it's safer to just try.
    // However, schema.sql has delimiters and comments.
    // Let's try executing it as a raw string.

    $pdo->exec($sql);

    echo "Database schema imported successfully!\n";
} catch (PDOException $e) {
    echo "Error importing schema: " . $e->getMessage() . "\n";
}
