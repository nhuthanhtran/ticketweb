<?php
    session_start();

    // Require login
    if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
        header("location: ../auth/login.php");
        exit;
    }

    // Require admin role
    if ($_SESSION["role"] !== "admin") {
        header("location: ../index.php"); 
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - View All Movies</title>

    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="../styles.css">
</head>
<body class="w3-light-grey">

    <div class="w3-container w3-blue-grey">
        <header class="w3-display-container w3-center">
            <div class="w3-display-right w3-container">
                <img src="../ticket.webp" alt="" style="width: 20%;">
            </div>

            <h1>Online Movie Ticket Booking</h1>
            <h2>Admin - Add Theater</h2>
        </header>

        <!-- Navigation -->
        <?php include "../mainMenu.php"; ?>

        <!-- Form -->
        <form action="addTheater.php" method="post" class="w3-container w3-sand">
            <fieldset>
                <label>Theater Name</label>
                <input type="text" name="name" class="w3-input"><br>

                <label>Total Seats</label>
                <input type="number" name="total_seats" class="w3-input" min="1"><br>
            </fieldset>

            <br><input type="submit" name="submit" class="w3-btn w3-blue-grey" value="Add Theater" />
        </form>

        <!-- Processing block -->
        <div class="w3-container w3-sand">
            <?php
                if (isset($_POST['submit'])) {
                    if (empty($_POST['name']) || empty($_POST['total_seats'])) {
                        echo "<p>You did not enter all required fields.</p>";
                        exit;
                    }

                    include "../config.php";

                    $name        = mysqli_real_escape_string($link, $_POST['name']);
                    $total_seats = (int) $_POST['total_seats'];

                    if ($total_seats <= 0) {
                        echo "<p>Total seats must be a positive number.</p>";
                        $link->close();
                        exit;
                    }

                    $sql  = "INSERT INTO theaters (name, total_seats) ";
                    $sql .= "VALUES ('$name', '$total_seats')";

                    if ($link->query($sql) === TRUE) {
                        $theater_id = $link->insert_id;

                        echo "<b>Theater created successfully!</b><br>";
                        echo "Theater ID: $theater_id<br>";
                        echo "Name: $name<br>";
                        echo "Total Seats: $total_seats<br>";
                    } else {
                        echo "<p class='w3-text-red'>Error: " . $link->error . "</p>";
                    }

                    $link->close();

                    // Refresh page after 2 seconds to reset the form and update state
                    header("Refresh:2");
                }
            ?>
        </div>
    </div>
</body>
</html>