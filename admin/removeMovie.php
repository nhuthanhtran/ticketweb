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
    <title>Admin - Remove Movies</title>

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
        <h2>Admin - Remove Movie</h2>
    </header>

    <?php include "../mainMenu.php"; ?>

    <form action="removeMovie.php" method="post" class="w3-container w3-sand">
        <fieldset>
            <label>Select Movie</label>
            <select name="movie" class="w3-select">
                <option value="" disabled selected>Choose Movie</option>

                <?php
                    include "../config.php";

                    // Only movies with NO showtimes
                    $sql  = "SELECT m.movie_id, m.title ";
                    $sql .= "FROM movies m LEFT JOIN showtimes s ";
                    $sql .= "ON m.movie_id = s.movie_id ";
                    $sql .= "WHERE s.showtime_id IS NULL ";
                    $sql .= "ORDER BY m.title;";

                    $result = $link->query($sql);

                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $id = $row["movie_id"];
                            $title = htmlspecialchars($row["title"]);
                            echo "<option value='$id'>$id - $title</option>";
                        }
                    } else {
                        echo "<option disabled>(No deletable movies)</option>";
                    }

                    $link->close();
                ?>
            </select>
            <br>
            <b>NOTE:</b> Movies with showtimes cannot be deleted.
        </fieldset>

        <br><input type="submit" name="submit" class="w3-btn w3-blue-grey" value="Delete Movie" />
    </form>

    <div class="w3-container w3-sand">
        <?php
            if (isset($_POST['submit'])) {
                if (empty($_POST['movie'])) {
                    echo "<p>You must select a movie.</p>";
                    exit;
                }

                $movie_id = $_POST["movie"];

                include "../config.php";

                $sql = "DELETE FROM movies WHERE movie_id = '$movie_id'";

                if ($link->query($sql) === TRUE) {
                    echo "<p class='w3-text-green'>Movie $movie_id deleted successfully!</p>";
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