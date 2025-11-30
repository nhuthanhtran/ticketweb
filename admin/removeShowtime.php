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
        <h2>Admin - Remove Showtime</h2>
    </header>

    <?php include "../mainMenu.php"; ?>

    <form action="removeShowtime.php" method="post" class="w3-container w3-sand">
        <fieldset>
            <label>Select Showtime</label>
            <select name="showtime" class="w3-select">
                <option value="" disabled selected>Select Showtime</option>

                <?php
                    include "../config.php";

                    // Only showtimes with no bookings
                    $sql  = "SELECT s.showtime_id, s.start_time, m.title ";
                    $sql .= "FROM showtimes s ";
                    $sql .= "LEFT JOIN bookings b ON s.showtime_id = b.showtime_id ";
                    $sql .= "JOIN movies m ON s.movie_id = m.movie_id ";
                    $sql .= "WHERE b.booking_id IS NULL ";
                    $sql .= "ORDER BY s.start_time;";

                    $result = $link->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $fmt = date("M d, Y h:i A", strtotime($row["start_time"]));
                            echo "<option value='".$row['showtime_id']."'>".
                                 $row['showtime_id']." - ".
                                 htmlspecialchars($row['title'])." - $fmt</option>";
                        }
                    } else {
                        echo "<option disabled>(No deletable showtimes)</option>";
                    }

                    $link->close();
                ?>
            </select>
            <br>
            <b>NOTE:</b> Cannot delete showtimes that have bookings.
        </fieldset>

        <br><input type="submit" name="submit" class="w3-btn w3-blue-grey" value="Delete Showtime">
    </form>

    <div class="w3-container w3-sand">
        <?php
            if (isset($_POST["submit"])) {
                if (empty($_POST["showtime"])) {
                    echo "<p>You must select a showtime.</p>";
                    exit;
                }

                include "../config.php";

                $showtime = $_POST["showtime"];

                $sql = "DELETE FROM showtimes WHERE showtime_id = '$showtime'";

                if ($link->query($sql) === TRUE) {
                    echo "<p class='w3-text-green'>Showtime deleted successfully!</p>";
                } else {
                    echo "<p class='w3-text-red'>Error: ".$link->error."</p>";
                }

                $link->close();
                header("Refresh:2");
            }
        ?>
    </div>

</div>
</body>
</html>