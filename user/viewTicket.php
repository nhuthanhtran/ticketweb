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
    <title>My Tickets</title>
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
                <img src="../ticket.webp" alt="" style="width: 20%;">
            </div>

            <h1>Online Movie Ticket Booking</h1>
            <h2>My Tickets</h2>
        </header>

        <?php include "../mainMenu.php"; ?>

        <div class="w3-container w3-sand">

            <?php
                include "../config.php";

                $user_id = $_SESSION["user_id"];

                // Retrieve all bookings for this user
                $sql  = "SELECT ";
                $sql .= "    b.booking_id, ";
                $sql .= "    b.tickets, ";
                $sql .= "    b.total_price, ";
                $sql .= "    b.booked_at, ";
                $sql .= "    s.start_time, ";
                $sql .= "    s.ticket_price, ";
                $sql .= "    m.title AS movie_title, ";
                $sql .= "    t.name  AS theater_name ";
                $sql .= "FROM bookings b ";
                $sql .= "JOIN showtimes s ON b.showtime_id = s.showtime_id ";
                $sql .= "JOIN movies m    ON s.movie_id = m.movie_id ";
                $sql .= "JOIN theaters t  ON s.theater_id = t.theater_id ";
                $sql .= "WHERE b.user_id = '$user_id' ";
                $sql .= "ORDER BY b.booked_at DESC;";

                $result = $link->query($sql);

                if ($result && $result->num_rows > 0) {
                    
                    echo "<table class='w3-table w3-striped w3-bordered w3-margin-top'>";
                    echo "  <tr class='w3-teal'>";
                    echo "      <th>Booking ID</th>";
                    echo "      <th>Movie</th>";
                    echo "      <th>Theater</th>";
                    echo "      <th>Showtime</th>";
                    echo "      <th>Tickets</th>";
                    echo "      <th>Price</th>";
                    echo "      <th>Total</th>";
                    echo "      <th>Booked At</th>";
                    echo "  </tr>";

                    while ($row = $result->fetch_assoc()) {

                        $showtime_fmt = date("M d, Y h:i A", strtotime($row["start_time"]));
                        $booked_fmt   = date("M d, Y h:i A", strtotime($row["booked_at"]));

                        echo "<tr>";
                        echo "  <td>".$row['booking_id']."</td>";
                        echo "  <td>".htmlspecialchars($row['movie_title'])."</td>";
                        echo "  <td>".htmlspecialchars($row['theater_name'])."</td>";
                        echo "  <td>".$showtime_fmt."</td>";
                        echo "  <td>".$row['tickets']."</td>";
                        echo "  <td>$".number_format($row['ticket_price'], 2)."</td>";
                        echo "  <td>$".number_format($row['total_price'], 2)."</td>";
                        echo "  <td>".$booked_fmt."</td>";
                        echo "</tr>";
                    }

                    echo "</table>";

                } else {
                    echo "<p>No bookings found.</p>";
                }

                $link->close();
            ?>

        </div>
    </div>
</body>
</html>