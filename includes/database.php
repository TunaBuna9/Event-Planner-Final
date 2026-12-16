<?php

$dbError =  "";
$config = require dirname($_SERVER['DOCUMENT_ROOT']) . '/config/db-config.php';

$dsn = 'mysql:host=' . $config['host'] . ';dbname=event_planner';

try {
    $db = new PDO($dsn, $config['user'], $config['password'], [
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC

    ]);
} catch (PDOException $pdoError) {
    $pdoError = $pdoError->getMessage();
    $dbError =  "We're sorry, we're unable to connect to the database at this time. Please check your connection or try again later!";
}

?>
<?php if ($dbError != '') { ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Database Error</title>
        <?php require __DIR__ . '/../includes/links.php';
        ?>

    </head>

    <body> <?php include 'includes/navigation.php' ?>


        <main>
            <div class="bord smallbox text-center">
                <p><?php echo htmlspecialchars($dbError) ?></p>

            </div>
        </main>
    </body>

    </html>
    <?php exit; ?>
<?php };
