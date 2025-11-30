<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Movie Ticket Booking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- W3.CSS -->
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles.css">
</head>

<body class="w3-light-grey">
    <!-- Header -->
    <header class="w3-display-container w3-center header-section">
        <div class="w3-display-right w3-container">
            <img src="ticket.webp" alt="Logo" style="width: 20%;">
        </div>

        <h1 class="w3-xxlarge">Online Movie Ticket Booking</h1>
        <h2 class="w3-large">Welcome! Choose a movie and showtime to book seats.</h2>
    </header>

    <!-- Menu -->
    <?php include "mainMenu.php"; ?>

    <!-- Main Content -->
    <div class="w3-content" style="max-width: 1000px; margin-top: 16px;">
        <div class="w3-card w3-white w3-padding">

            <h3>Now Showing & Available Showtimes</h3>

            <?php
                include "config.php";

                $sql  = "SELECT ";
                $sql .= "    m.movie_id, ";
                $sql .= "    m.title, ";
                $sql .= "    m.genre, ";
                $sql .= "    m.rating, ";
                $sql .= "    s.showtime_id, ";
                $sql .= "    s.start_time, ";
                $sql .= "    s.ticket_price, ";
                $sql .= "    t.name AS theater_name ";
                $sql .= "FROM showtimes s ";
                $sql .= "JOIN movies m ON s.movie_id = m.movie_id ";
                $sql .= "JOIN theaters t ON s.theater_id = t.theater_id ";
                $sql .= "WHERE m.status = 'now_showing' ";
                $sql .= "ORDER BY m.title, s.start_time;";

                $result = $link->query($sql);

                if ($result->num_rows > 0) {

                    echo "<table class='w3-table w3-striped w3-bordered w3-margin-top'>";
                    echo "    <tr class='w3-teal'>";
                    echo "        <th>Movie Title</th>";
                    echo "        <th>Genre & Rating</th>";
                    echo "        <th>Theater</th>";
                    echo "        <th>Date & Time</th>";
                    echo "        <th>Price</th>";
                    echo "        <th>Action</th>";
                    echo "    </tr>";

                    while ($row = $result->fetch_assoc()) {

                        $start = strtotime($row['start_time']);
                        $formatTime = date("M d, Y h:i A", $start);
                        $displayGR = $row['genre'];
                        if (!empty($row['rating'])) {
                            $displayGR .= " (" . $row['rating'] . ")";
                        }

                        echo "<tr>";
                        echo "    <td>" . $row['title'] . "</td>";
                        echo "    <td>" . $displayGR . "</td>";
                        echo "    <td>" . $row['theater_name'] . "</td>";
                        echo "    <td>" . $formatTime . "</td>";
                        echo "    <td>$" . number_format($row['ticket_price'], 2) . "</td>";
                        echo "    <td><a class='w3-button w3-green w3-small' href='user/bookTicket.php?showtime_id=" . $row['showtime_id'] . "'>Book</a></td>";
                        echo "</tr>";
                    }

                    echo "</table>";

                } else {
                    echo "0 results<br>";
                }

                $link->close();
            ?>

        </div>
    </div>

</body>
</html>