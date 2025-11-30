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
        <h2>Admin - Add Movie</h2>
    </header>

    <?php include "../mainMenu.php"; ?>

    <!-- Add Movie Form -->
    <form action="addMovie.php" method="post" class="w3-container w3-sand">
        <fieldset>
            <label>Movie Title</label>
            <input type="text" name="title" class="w3-input"><br>

            <label>Genre</label>
            <input type="text" name="genre" class="w3-input"><br>

            <label>Rating (e.g., PG, PG-13, R)</label>
            <input type="text" name="rating" class="w3-input"><br>

            <label>Status</label>
            <select name="status" class="w3-select">
                <option value="now_showing">Now Showing</option>
                <option value="coming_soon">Coming Soon</option>
            </select>
        </fieldset>

        <br><input type="submit" name="submit" class="w3-btn w3-blue-grey" value="Add Movie" />
    </form>

    <!-- Processing block -->
    <div class="w3-container w3-sand">
        <?php
            if (isset($_POST['submit'])) {
                if (empty($_POST['title']) || empty($_POST['genre']) || empty($_POST['status'])) {
                    echo "<p>You did not enter all required fields.</p>";
                    exit;
                }

                include "../config.php";

                $title  = mysqli_real_escape_string($link, $_POST['title']);
                $genre  = mysqli_real_escape_string($link, $_POST['genre']);
                $rating = mysqli_real_escape_string($link, $_POST['rating']);
                $status = mysqli_real_escape_string($link, $_POST['status']);

                $sql  = "INSERT INTO movies (title, genre, rating, status) ";
                $sql .= "VALUES ('$title', '$genre', '$rating', '$status')";

                if ($link->query($sql) === TRUE) {
                    $movie_id = $link->insert_id;

                    echo "<b>Movie created successfully!</b><br>";
                    echo "Movie ID: $movie_id<br>";
                    echo "Title: $title<br>";
                    echo "Genre: $genre<br>";
                    echo "Rating: " . ($rating ?: "N/A") . "<br>";
                    echo "Status: $status<br>";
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