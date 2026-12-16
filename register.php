<?php
session_start();

require __DIR__ . '/includes/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/classes/Event.php';

// __ REGISTRATION FORM CODE __
$reg_name = "";
$reg_email = "";
$event = "";

// Error handling from id get 
$urlerrors = [];
$urlerrors['invalid_id'] = "";
$urlerrors['id_nomatch'] = "";
$urlerrors['date'] = "";
$urlerrors['title'] = "";

// User input error handling
$errors = [];

// Page display toggle
$succsess = false;

// Time variable placeholder
$uniEvent = '';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = filter_input(INPUT_GET, 'event_id', FILTER_VALIDATE_INT) ?? false;
    $id_check = filter_input(INPUT_GET, 'event_id');

    // Empty id
    if ($id_check == '') {
        $event = false;
        $urlerrors['invalid_id'] = "Please enter an event id or select an event from the upcoming events list!";
        $urlerrors['title'] = "No event Found";
    }

    // Not int ID
    elseif ($id === false) {
        $event = false;
        $urlerrors['invalid_id'] = "Sorry, that's not a valid event id. Please only search using the id number, or check out upcoming events page for more exciting events!";
        $urlerrors['title'] = "No event Found";
    } else {
        $event = getEvent($db, (int) $id);

        // No match for validated id
        if ($event == null) {
            $event === false;
            $urlerrors['id_nomatch'] = "Sorry, there's no event matching that id. Please try again, or check out upcoming events page for more exciting events!";
            $urlerrors['title'] = "No event Found";
        }
        // ID was valid and in database
        else {
            $uniCurDay = time();

            // Date Check
            if ($uniCurDay >= strtotime($event['event_date'])) {
                $event = false;
                $urlerrors['date'] = "Sorry, this event is already over. Check out upcoming events page for exciting events you can join today!";
                $urlerrors['title'] = "This event is over.";
            }
        }
    }
}

// Data to send to sql staements
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
    $reg_name = trim(filter_input(INPUT_POST, 'name') ?? '');
    $reg_email = trim(filter_input(INPUT_POST, 'email') ?? '');

    $event = getEvent($db, (int) $id);

    if (!$reg_name) {
        $errors['name'] = 'Please enter your first and last name.';
    };

    if (!$reg_email) {
        $errors['email'] = 'Please enter your email address.';
    } else {
        $checkEmail = trim(filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL) ?? '');
        if ($checkEmail === '') {
            $errors['email'] = 'That address does not exist. Please enter a valid email address';
        }
    };

    // Confirmation Display
    if (!$errors) {
        $succsess = true;
        $uniEvent = strtotime($event['event_date']);

        // Register's user + info to database
        eventRegister($db, $id, $reg_name, $reg_email);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php if ($event != false) { ?>
            <?php echo htmlspecialchars("Sign up for " . $event['title']) ?>
        <?php } else { ?>
            Event Not Found
        <?php } ?>
    </title>
    <?php include 'includes/links.php' ?>

</head>

<body>
    <?php include 'includes/navigation.php' ?>

    <main>
        <!-- Sign up Form -->
        <?php if ($event != false && $succsess != true) { ?>
            <div class="bord smallbox">

                <a href="eventdetail.php?id=<?php echo $id ?>"> <i class="fa-solid fa-arrow-left-long"></i> Back to Event Details</a>
                <br>

                <form action="register.php" method="POST" novalidate>
                    <h1 class="text-center">Register for <?php echo htmlspecialchars($event['title']) ?></h1>

                    <!-- Event ID -->
                    <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($id) ?>">

                    <!-- Users Sign up name -->
                    <label class="formLabel" for="name"> First and Last Name: </label>
                    <input
                        class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                        type="text"
                        id="name"
                        name="name"
                        value="<?= htmlspecialchars($reg_name); ?>">

                    <?php if (isset($errors['name'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['name']) ?></div>
                    <?php endif; ?>

                    <!-- User sign up email -->
                    <label class="formLabel" for="email"> Email Address: </label>
                    <input
                        class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                        type="text"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($reg_email); ?>">

                    <?php if (isset($errors['email'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['email']) ?></div>
                    <?php endif; ?>

                    <div class="text-center mt-2 signup">
                        <button type="submit">Register for <?php echo htmlspecialchars($event['title']) ?></button>
                    </div>
                </form>
            </div>

        <?php } ?>

        <!-- Major erros and alt display -->
        <?php if ($event === false) { ?>
            <div class="bord smallbox vAdjust text-center signup">
                <h2 class="sublabel"><?php echo htmlspecialchars($urlerrors['title']) ?></h2>

                <p><?php echo htmlspecialchars($urlerrors['date']) ?>
                    <?php echo htmlspecialchars($urlerrors['invalid_id']) ?>
                    <?php echo htmlspecialchars($urlerrors['id_nomatch']) ?></p>

                <a href="events.php"><button>Back to Events</button></a>

            </div>
        <?php } ?>

        <?php if ($succsess == true) { ?>
            <div class="bord smallbox">

                <h1>
                    You're all signed up!
                </h1>
                <div>
                    <p class="eventTitle">Event: <?php echo htmlspecialchars($event['title']) ?></p>

                    <p>
                        Registered Attendee: <?php echo htmlspecialchars($reg_name) ?>
                        <br>
                        Registered Email: <?php echo htmlspecialchars($reg_email) ?>


                    <ul>
                        <li>Date: <?php echo htmlspecialchars(date('F j, Y - g:ia', $uniEvent)); ?></li>
                        <li>Location: <?php echo htmlspecialchars($event['location']) ?></li>
                    </ul>
                    <hr>

                    <!-- BAck to events button -->
                    <div class="text-center pt-1 signup">
                        <a href="events.php">
                            <button>Back to Events</button>
                        </a>
                    </div>


                    </p>
                </div>
            </div>
        <?php } ?>


    </main>
</body>

</html>