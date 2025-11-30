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
        <h2>Admin - View Movies</h2>
    </header>

    <?php include "../mainMenu.php"; ?>

    <div class="w3-container w3-sand">

        <?php
            include "../config.php";

            $sql = "SELECT movie_id, title, genre, rating, status FROM movies ORDER BY title";

            $result = $link->query($sql);

            if ($result->num_rows > 0) {
                echo "<table class='w3-table w3-striped w3-bordered w3-margin-top'>";
                echo "<tr class='w3-teal'>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Genre</th>
                        <th>Rating</th>
                        <th>Status</th>
                      </tr>";

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>".$row['movie_id']."</td>";
                    echo "<td>".htmlspecialchars($row['title'])."</td>";
                    echo "<td>".htmlspecialchars($row['genre'])."</td>";
                    echo "<td>".htmlspecialchars($row['rating'])."</td>";
                    echo "<td>".$row['status']."</td>";
                    echo "</tr>";
                }

                echo "</table>";
            } else {
                echo "<p>No movies found.</p>";
            }

            $link->close();
        ?>

    </div>
</div>

</body>
</html>