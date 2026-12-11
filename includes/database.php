<?php
$config = require dirname($_SERVER['DOCUMENT_ROOT']) . '/config/db-config.php';

$dsn = 'mysql:host=' . $config['host'] . ';dbname=event_planner';

try {
    $db = new PDO($dsn, $config['user'], $config['password'], [
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC

    ]);
} catch (PDOException $pdoError) {
    $pdoError = $pdoError->getMessage();
    echo "We're sorry, we're unable to connect to the database at this time...";
    exit;
}
