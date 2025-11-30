<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
?>

<div class="w3-bar w3-black">
    <a href="index.php" class="w3-bar-item w3-button">Home</a>

    <?php
        if (!empty($_SESSION['role']) && $_SESSION['role'] === 'admin') {
            echo "<a href='/admin/viewAllTickets.php' class='w3-bar-item w3-button'>All Tickets</a>";
            echo "<div class='w3-dropdown-hover'>";
            echo "  <button class='w3-button w3-black'>Movie</button>";
            echo "      <div class='w3-dropdown-content w3-bar-block w3-border'>";
            echo "          <a href='/admin/addMovie.php' class='w3-bar-item w3-button'>Add</a>";
            echo "          <a href='/admin/viewMovie.php' class='w3-bar-item w3-button'>View All</a>";
            echo "          <a href='/admin/removeMovie.php' class='w3-bar-item w3-button'>Delete</a>";
            echo "      </div>";
            echo "</div>";

            echo "  <button class='w3-button w3-black'>Showtimes</button>";
            echo "      <div class='w3-dropdown-content w3-bar-block w3-border'>";
            echo "          <a href='/admin/addShowtime.php' class='w3-bar-item w3-button'>Add</a>";
            echo "          <a href='/admin/viewShowtime.php' class='w3-bar-item w3-button'>View All</a>";
            echo "          <a href='/admin/removeShowtime.php' class='w3-bar-item w3-button'>Delete</a>";
            echo "      </div>";
            echo "</div>";

            echo "  <button class='w3-button w3-black'>Theater</button>";
            echo "      <div class='w3-dropdown-content w3-bar-block w3-border'>";
            echo "          <a href='/admin/newTheater.php' class='w3-bar-item w3-button'>Add</a>";
            echo "          <a href='/admin/viewTheater.php' class='w3-bar-item w3-button'>View All</a>";
            echo "      </div>";
            echo "</div>";
        }
    ?>

    <?php 
        if (!empty($_SESSION['role']) && $_SESSION['role'] === 'user') {
            echo "<a href='/user/bookTicket.php' class='w3-bar-item w3-button'>Book New Tickets</a>";
            echo "<a href='/user/viewTicket.php' class='w3-bar-item w3-button'>View My Tickets</a>";
            echo "<a href='/user/cancelTicket.php' class='w3-bar-item w3-button'>Cancel My Tickets</a>";
        }
    ?>

    <div class="w3-right">
        <?php
            if (empty($_SESSION['user_id'])) {
                echo "<a href='/auth/login.php' class='w3-bar-item w3-button'>Login</a>";
                echo "<a href='/auth/register.php' class='w3-bar-item w3-button'>Register</a>";
            } else {
                $name = htmlspecialchars($_SESSION['name'] ?? 'User');
                echo "<span class='w3-bar-item'>Hello, $name</span>";
                echo "<a href='/auth/reset-password.php' class='w3-bar-item w3-button'>Reset Password</a>";
                echo "<a href='/auth/logout.php' class='w3-bar-item w3-button'>Logout</a>";
            }
        ?>
    </div>
</div>