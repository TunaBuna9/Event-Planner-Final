<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Ocean Star - Home</title>
    <?php include 'includes/links.php' ?>

</head>

<body>
    <?php include 'includes/navigation.php' ?>

    <main class="fullpage">
            <h1 id="mainTitle">The Ocean Star</h1>
            <div class="text-center">
                <h2>North Walter City's Offical Stop for all local events!</h2>
                <hr>
            <p>Whether you're looking for a relaxing day by the pool or looking for a brand new adventure, you're sure to find something new and exciting to do!</p>
            <hr>
            </div>


                <h3>Q&A</h3>

            <div class="accord">
                <div class="accordion" id="accordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                <b>Are all these event family friendly?</b>
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordion">
                            <div class="accordion-body">
                                To ensure all events are given equal spotlight for engagement, events are not limited to certain age ranges. Some events may or may not require certain age verification at the venue, so make sure to read the description and review the events details to make sure it aligns with you and your families values before attending.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                <b>Accordion Item #2</b>
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordion">
                            <div class="accordion-body">
                                TEXT GOES HERE

                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                <b>Accordion Item #3</b>
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                TEXT GOES HERE

                            </div>
                        </div>
                    </div>
                </div>

            </div>

    </main>

    
</body>

</html>