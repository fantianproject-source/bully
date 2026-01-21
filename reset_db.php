<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1', 'root', '');
    
    // Drop and recreate database
    $pdo->exec('DROP DATABASE IF EXISTS pengaduan_bully');
    $pdo->exec('CREATE DATABASE pengaduan_bully CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    
    echo "✓ Database reset successfully!\n";
} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}
