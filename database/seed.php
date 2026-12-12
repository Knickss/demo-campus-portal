<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../config/db_connect.php';

if ((int) $conn->query('SELECT COUNT(*) FROM users')->fetch_row()[0] !== 0) {
    fwrite(STDERR, "The users table already contains records. Use an empty demo database.\n");
    exit(1);
}

$demoPassword = bin2hex(random_bytes(10));
$passwordHash = password_hash($demoPassword, PASSWORD_DEFAULT);
$fixture = file_get_contents(__DIR__ . '/demo-data.sql');
if ($fixture === false) {
    fwrite(STDERR, "Could not read the demo data file.\n");
    exit(1);
}

$conn->begin_transaction();
try {
    $setHash = $conn->prepare('SET @demo_hash = ?');
    $setHash->bind_param('s', $passwordHash);
    $setHash->execute();
    $setHash->close();

    $conn->multi_query($fixture);
    while ($conn->more_results()) {
        $conn->next_result();
    }
    $conn->commit();
} catch (mysqli_sql_exception $error) {
    $conn->rollback();
    fwrite(STDERR, "Could not seed the demo database: {$error->getMessage()}\n");
    exit(1);
}

echo "Demo accounts: demo.admin, demo.faculty, demo.student\n";
echo "Local demo password: {$demoPassword}\n";
