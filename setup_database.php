<?php
$host = '127.0.0.1';
$username = 'root';
$password = '';

try {
    // 1. Connect without DB
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Create DB
    echo "Creating database...\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS dugsiga_manager");
    echo "Database created or already exists.\n";

    // 3. Select DB
    $pdo->exec("USE dugsiga_manager");

    // 4. Read SQL file
    $sqlFile = __DIR__ . '/database/dugsiga_manager.sql';
    if (!file_exists($sqlFile)) {
        die("Error: SQL file not found at $sqlFile");
    }

    $sql = file_get_contents($sqlFile);

    // 5. Execute SQL (split by semicolon if needed, but PDO might handle multiple queries if configured, or we just exec)
    // PDO exec() allows multiple queries usually.
    $pdo->exec($sql);

    echo "Tables imported successfully.\n";
    echo "Admin User: admin / admin123\n";
    echo "Done!";

} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage());
}
?>