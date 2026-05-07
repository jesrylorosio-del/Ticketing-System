<?php
define('DB_HOST', 'sql208.infinityfree.com');
define('DB_PORT', '3306');
define('DB_PASSWORD', 'My_Password');
define('DB_USER', 'if0_41808281');
define('DB_DATABASE', 'if0_41808281_ticketingsys');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_DATABASE . ";charset=utf8",
        DB_USER,
        DB_PASSWORD
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Connection Failed: " . $e->getMessage());
}
?>
