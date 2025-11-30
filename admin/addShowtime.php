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
        <h2>Admin - Add Showtime</h2>
    </header>

    <?php include "../mainMenu.php"; ?>

    <form action="addShowtime.php" method="post" class="w3-container w3-sand">
        <fieldset>

            <!-- Movie Dropdown -->
            <label>Movie</label>
            <select name="movie" class="w3-select">
                <option value="" disabled selected>Select Movie</option>
                <?php
                    include "../config.php";
                    $sql = "SELECT movie_id, title FROM movies ORDER BY title";
                    $result = $link->query($sql);

                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='".$row['movie_id']."'>".$row['movie_id']." - ".htmlspecialchars($row['title'])."</option>";
                    }
                ?>
            </select><br><br>

            <!-- Theater Dropdown -->
            <label>Theater</label>
            <select name="theater" class="w3-select">
                <option value="" disabled selected>Select Theater</option>
                <?php
                    $sql = "SELECT theater_id, name FROM theaters ORDER BY name";
                    $result = $link->query($sql);

                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='".$row['theater_id']."'>".$row['theater_id']." - ".htmlspecialchars($row['name'])."</option>";
                    }

                    $link->close();
                ?>
            </select><br><br>

            <label>Date & Time</label>
            <input type="datetime-local" name="start_time" class="w3-input"><br>

            <label>Ticket Price</label>
            <input type="number" step="0.01" name="ticket_price" class="w3-input">

        </fieldset>

        <br><input type="submit" name="submit" class="w3-btn w3-blue-grey" value="Add Showtime">
    </form>

    <div class="w3-container w3-sand">
        <?php
            if (isset($_POST["submit"])) {

                if (empty($_POST["movie"]) || empty($_POST["theater"]) || empty($_POST["start_time"]) || empty($_POST["ticket_price"])) {
                    echo "<p>Please fill all required fields.</p>";
                    exit;
                }

                include "../config.php";

                $movie   = $_POST["movie"];
                $theater = $_POST["theater"];
                $start   = $_POST["start_time"];
                $price   = $_POST["ticket_price"];

                $sql  = "INSERT INTO showtimes (movie_id, theater_id, start_time, ticket_price) ";
                $sql .= "VALUES ('$movie', '$theater', '$start', '$price')";

                if ($link->query($sql) === TRUE) {
                    $id = $link->insert_id;

                    echo "<b>Showtime created successfully!</b><br>";
                    echo "Showtime ID: $id<br>";
                    echo "Movie: $movie<br>";
                    echo "Theater: $theater<br>";
                    echo "Start: $start<br>";
                    echo "Price: $price<br>";
                } else {
                    echo "<p class='w3-text-red'>Error: ".$link->error."</p>";
                }

                $link->close();
            }
        ?>
    </div>

</div>
</body>
</html>