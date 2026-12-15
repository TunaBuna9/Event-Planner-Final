<?php
session_start();
require __DIR__ . '/includes/database.php';
require __DIR__ . '/includes/functions.php';


$username = '';
$password = '';
$loginErrors = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $loginErrors = "Please enter your username and password.";
    } else {
        $credCheck = adminCheck($db, $username, $password);

        if ($credCheck && password_verify($password, $credCheck['password_hash'])) {

            $_SESSION['user_id'] = $credCheck['id'];
            $_SESSION['username'] = $credCheck['username'];
            $_SESSION['admin'] = true;

            header('Location: modify.php');
            exit;
        } else {
            $loginErrors = "Your username or password is incorrect.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'includes/links.php' ?>

    <title>The Ocean Star - Login</title>

</head>

<body>
    <?php include 'includes/navigation.php' ?>
    <main>

        <div class="bord smallbox text-center vAdjust">
            <h1>Login</h1>
            <form action="login.php" method="POST">

                <div class="log-spacing">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>">
                    <br>
                </div>

                <!-- Don't keep value -->
                <div class="log-spacing">
                    <label for="password">Password:</label>
                    <!-- PAssword instead of text to hide input (Shows dots) -->
                    <input type="password" id="password" name="password">
                </div>

                    <!-- For alignment -->
                <div class="log-spacingXS">
                    <label></label>
                    <?php if ($loginErrors != '') { ?>
                        <p class="logErrors"><?php echo htmlspecialchars($loginErrors) ?></p>
                    <?php } ?>
                </div>

                <p class="text-center mt-3 signup"><button type="submit">Log in</button></p>
            </form>

        </div>
    </main>

</body>

</html>