<?php
    session_start();

    // Require login
    if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
        header("location: ../auth/login.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Movie Tickets</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- W3.CSS -->
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../styles.css">
</head>
<body class="w3-light-grey">

    <div class="w3-container w3-blue-grey">
        <header class="w3-display-container w3-center">
            <div class="w3-display-right w3-container">
                <img src="../ticket.webp" alt="Logo" style="width: 20%;">
            </div>

            <h1>Online Movie Ticket Booking</h1>
            <h2>New Booking</h2>
        </header>

        <?php include "../mainMenu.php"; ?>

        <!-- Booking Form -->
        <form action="bookTicket.php" method="post" class="w3-container">
            <fieldset class="w3-margin-bottom">

                <label>Movie &amp; Showtime</label>
                <select name="showtime" class="w3-select">
                    <option value="" disabled selected>Choose movie and showtime</option>
                    <?php
                        // Load available showtimes
                        include "../config.php";

                        $sql  = "SELECT s.showtime_id, ";
                        $sql .= "       s.start_time, ";
                        $sql .= "       s.ticket_price, ";
                        $sql .= "       m.title AS movie_title, ";
                        $sql .= "       t.name  AS theater_name ";
                        $sql .= "FROM showtimes s ";
                        $sql .= "JOIN movies m   ON s.movie_id = m.movie_id ";
                        $sql .= "JOIN theaters t ON s.theater_id = t.theater_id ";
                        $sql .= "WHERE m.status = 'now_showing' ";
                        $sql .= "ORDER BY m.title, s.start_time;";

                        $result = $link->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $id      = $row["showtime_id"];
                                $title   = $row["movie_title"];
                                $theater = $row["theater_name"];
                                $time    = date("M d, Y h:i A", strtotime($row["start_time"]));
                                $price   = number_format($row["ticket_price"], 2);

                                echo "<option value='$id'>";
                                echo htmlspecialchars("$title | $theater | $time | $$price");
                                echo "</option>";
                            }
                        }

                        $link->close();
                    ?>
                </select><br><br>

                <label>Number of Tickets</label>
                <input type="number" class="w3-input" name="tickets" min="1"><br>

            </fieldset>

            <input type="submit" name="submit" class="w3-btn w3-blue-grey" value="Book Tickets" />
        </form>

        <div class="w3-container w3-margin-top">
            <?php
                if (isset($_POST['submit'])) {
                    if (empty($_POST['showtime']) || empty($_POST['tickets'])) {
                        echo "<p class='w3-text-red'>
                                You have not entered all the required information.<br>
                                Please go back and try again.
                                </p>";
                        exit;
                    }

                    include "../config.php";

                    $user_id     = $_SESSION["user_id"];
                    $showtime_id = mysqli_real_escape_string($link, $_POST['showtime']);
                    $tickets_raw = $_POST['tickets'];

                    // Validate tickets as positive integer
                    if (!ctype_digit($tickets_raw) || (int)$tickets_raw <= 0) {
                        echo "<p class='w3-text-red'>
                                Number of tickets must be a positive whole number.
                                </p>";
                        $link->close();
                        exit;
                    }

                    $tickets = (int)$tickets_raw;

                    // check if the ticket number over the available seats
                    $sql_seats  = "SELECT t.total_seats ";
                    $sql_seats .= "FROM showtimes s ";
                    $sql_seats .= "JOIN theaters t ON s.theater_id = t.theater_id ";
                    $sql_seats .= "WHERE s.showtime_id = '$showtime_id' ";

                    $result_seats = $link->query($sql_seats);

                    if (!$result_seats || $result_seats->num_rows == 0) {
                        echo "<p class='w3-text-red'>Could not verify theater capacity.</p>";
                        $link->close();
                        exit;
                    }

                    $rowSeats = $result_seats->fetch_assoc();
                    $total_seats = (int)$rowSeats["total_seats"];

                    // Count already booked tickets
                    $sql_used  = "SELECT SUM(tickets) AS used_seats ";
                    $sql_used .= "FROM bookings ";
                    $sql_used .= "WHERE showtime_id = '$showtime_id' ";

                    $result_used = $link->query($sql_used);
                    $rowUsed = $result_used->fetch_assoc();

                    $used_seats = (int)$rowUsed["used_seats"]; 

                    $available_seats = $total_seats - $used_seats;

                    if ($tickets > $available_seats) {
                        echo "<p class='w3-text-red'>
                                Not enough seats available.<br>
                                Total seats: $total_seats<br>
                                Already booked: $used_seats<br>
                                Remaining: $available_seats<br>
                                You requested: $tickets<br>
                            </p>";
                        $link->close();
                        exit;
                    }

                    // Look up ticket price and showtime info
                    $sql_info  = "SELECT s.ticket_price, s.start_time, ";
                    $sql_info .= "       m.title AS movie_title, ";
                    $sql_info .= "       t.name  AS theater_name ";
                    $sql_info .= "FROM showtimes s ";
                    $sql_info .= "JOIN movies m   ON s.movie_id = m.movie_id ";
                    $sql_info .= "JOIN theaters t ON s.theater_id = t.theater_id ";
                    $sql_info .= "WHERE s.showtime_id = '$showtime_id' ";

                    $result_info = $link->query($sql_info);

                    if ($result_info && $result_info->num_rows == 1) {
                        $rowInfo      = $result_info->fetch_assoc();
                        $movie_title  = $rowInfo["movie_title"];
                        $theater_name = $rowInfo["theater_name"];
                        $start_time   = date("M d, Y h:i A", strtotime($rowInfo["start_time"]));
                        $ticket_price = (float)$rowInfo["ticket_price"];

                        // Calculate total price
                        $total_price = $tickets * $ticket_price;

                        // Insert booking into database, including total_price
                        $orderDate = date("Y-m-d H:i:s");

                        $sql_insert  = "INSERT INTO bookings (user_id, showtime_id, tickets, total_price, booked_at) ";
                        $sql_insert .= "VALUES ('$user_id', '$showtime_id', '$tickets', '$total_price', '$orderDate');";

                        if ($link->query($sql_insert) === TRUE) {
                            $booking_id = $link->insert_id;

                            echo "<strong class='w3-text-green'>Booking successfully created!</strong><br>";
                            echo "Booking ID: $booking_id<br>";
                            echo "Created on: $orderDate<br>";
                            echo "Movie: " . htmlspecialchars($movie_title) . "<br>";
                            echo "Theater: " . htmlspecialchars($theater_name) . "<br>";
                            echo "Showtime: $start_time<br>";
                            echo "Tickets: $tickets<br>";
                            echo "Total Price: $" . number_format($total_price, 2) . "<br>";
                        } else {
                            echo "<p class='w3-text-red'>Error: " . $link->error . "</p>";
                        }
                    } else {
                        echo "<p class='w3-text-red'>Invalid showtime selected.</p>";
                    }

                    $link->close();
                }
            ?>
        </div> 
    </div>
</body>
</html>