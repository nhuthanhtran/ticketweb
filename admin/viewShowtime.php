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
            <h2>Admin - View Showtimes</h2>
        </header>

    <?php include "../mainMenu.php"; ?>

    <div class="w3-container w3-sand">

        <?php
            include "../config.php";

            $sql  = "SELECT s.showtime_id, s.start_time, s.ticket_price, ";
            $sql .= "m.title AS movie_title, t.name AS theater_name ";
            $sql .= "FROM showtimes s ";
            $sql .= "JOIN movies m ON s.movie_id = m.movie_id ";
            $sql .= "JOIN theaters t ON s.theater_id = t.theater_id ";
            $sql .= "ORDER BY s.start_time ASC;";

            $result = $link->query($sql);

            if ($result->num_rows > 0) {
                echo "<table class='w3-table w3-striped w3-bordered w3-margin-top'>";
                echo "<tr class='w3-teal'>
                        <th>ID</th>
                        <th>Movie</th>
                        <th>Theater</th>
                        <th>Date & Time</th>
                        <th>Ticket Price</th>
                      </tr>";

                while ($row = $result->fetch_assoc()) {
                    $fmt = date("M d, Y h:i A", strtotime($row["start_time"]));

                    echo "<tr>";
                    echo "  <td>".$row['showtime_id']."</td>";
                    echo "  <td>".htmlspecialchars($row['movie_title'])."</td>";
                    echo "  <td>".htmlspecialchars($row['theater_name'])."</td>";
                    echo "  <td>$fmt</td>";
                    echo "  <td>$".number_format($row['ticket_price'], 2)."</td>";
                    echo "</tr>";
                }

                echo "</table>";
            } else {
                echo "<p>No showtimes found.</p>";
            }

            $link->close();
        ?>
    </div>

</div>
</body>
</html>