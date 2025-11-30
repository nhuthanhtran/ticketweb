<?php
    define("DB_SERVER", "ggcdomains");
    define("DB_USERNAME", "ntrandom_guest");
    define("DB_PASSWORD", "ggcITEC4450");
    define("DB_NAME", "ntrandom_ticketdb");

    #attempt to connect to MySQL
    $link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

    //check connection
    if ($link === false) {
        die("ERROR: Could not connect. ".mysqli_connect_error());
    }
?>