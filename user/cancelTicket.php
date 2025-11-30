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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie - Cancel Ticket</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="../styles.css" >
</head>
<body class="w3-light-grey">
    <div class="w3-container w3-blue-grey">
        <header class="w3-display-container w3-center">
            <div class="w3-display-right w3-container">
                <img src="../ticket.webp" alt="" style="width: 20%;">
            </div>

            <h1>Online Movie Ticket Booking</h1>
            <h2>Cancel Ticket</h2>
        </header>

        <?php include "../mainMenu.php"; ?>

        <form action="cancelTicket.php" method="post" class="w3-container w3-sand">
            <fieldset>
                <label>Booking</label>
                <select name="booking" class="w3-select">
                    <option value="" disabled selected>Choose Booking</option>
                    <?php
                        include "../config.php";

                        $user_id = $_SESSION["user_id"];

                        // Retrieve bookings for this user
                        $sql  = "SELECT b.booking_id, b.tickets, b.total_price, ";
                        $sql .= "       s.start_time, ";
                        $sql .= "       m.title AS movie_title, ";
                        $sql .= "       t.name  AS theater_name ";
                        $sql .= "FROM bookings b ";
                        $sql .= "JOIN showtimes s ON b.showtime_id = s.showtime_id ";
                        $sql .= "JOIN movies m    ON s.movie_id = m.movie_id ";
                        $sql .= "JOIN theaters t  ON s.theater_id = t.theater_id ";
                        $sql .= "WHERE b.user_id = '$user_id' ";
                        $sql .= "ORDER BY s.start_time;";

                        $result = $link->query($sql);

                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $bookingId   = $row['booking_id'];
                                $movieTitle  = $row['movie_title'];
                                $theaterName = $row['theater_name'];
                                $startTime   = date("M d, Y h:i A", strtotime($row['start_time']));
                                $tickets     = $row['tickets'];
                                $totalPrice  = number_format($row['total_price'], 2);

                                $label = "$bookingId - $movieTitle | $theaterName | $startTime | $tickets ticket(s) | $$totalPrice";

                                echo "<option value='$bookingId'>" . htmlspecialchars($label) . "</option>";
                            }
                        } else {
                            echo "<option value='' disabled>(No bookings available to cancel)</option>";
                        }

                        $link->close();
                    ?>
                </select><br>
                <b>NOTE</b>: Cancelling a ticket will permanently remove this booking.
            </fieldset>
            <br><input type="submit" name="submit" class="w3-btn w3-blue-grey" value="Cancel Ticket" />
        </form>

        <div class="w3-container w3-sand">
            <?php
                if (isset($_POST['submit'])) {
                    if (!isset($_POST['booking']) || $_POST['booking'] === "") {
                        echo "<p>You have not selected a booking.<br>
                                Please go back and try again.</p>";
                        exit;
                    }

                    $booking_id = $_POST['booking'];
                    $user_id    = $_SESSION["user_id"];

                    include "../config.php";

                    // Delete only if this booking belongs to the current user
                    $sql  = "DELETE FROM bookings ";
                    $sql .= "WHERE booking_id = '$booking_id' ";
                    $sql .= "AND user_id = '$user_id'";

                    if ($link->query($sql) === TRUE) {
                        echo "Booking record with booking_id=$booking_id successfully cancelled!<br>";
                    } else {
                        echo "Error: " . $sql . "<br>" . $link->error;
                    }

                    $link->close();

                    // Refresh current page to update the dropdown list
                    header("location: ../user/cancelTicket.php");
                }
            ?>
        </div>
    </div>
</body>
</html>
