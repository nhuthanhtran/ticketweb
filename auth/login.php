<?php
    // initialize the session
    session_start();

    // if user already logged in, redirect to home page
    if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
        header("location: ../index.php");
        exit;
    }

    require_once "../config.php";

    // define variables and initialize empty variables
    $email = $password = "";
    $email_err = $password_err = "";

    // processing form data when form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // check if email is empty
        if (empty(trim($_POST["email"]))) {
            $email_err = "Please enter your email.";
        } else {
            $email = trim($_POST["email"]);
        }

        // check if password is empty
        if (empty(trim($_POST["password"]))) {
            $password_err = "Please enter your password.";
        } else {
            $password = trim($_POST["password"]);
        }

        // validate credentials
        if (empty($email_err) && empty($password_err)) {
            // prepare a select statement
            $sql = "SELECT user_id, name, email, password, role FROM users WHERE email = ?";

            if ($stmt = mysqli_prepare($link, $sql)) {
                // bind variables to the prepared statement as parameters
                mysqli_stmt_bind_param($stmt, "s", $param_email);

                // set parameters
                $param_email = $email;

                // attempt to execute the prepared statement
                if (mysqli_stmt_execute($stmt)) {
                    // store result
                    mysqli_stmt_store_result($stmt);

                    // check if email exists, if yes then verify the password
                    if (mysqli_stmt_num_rows($stmt) == 1) {

                        // initialize $hashed_password to satisfy analyzers
                        $hashed_password = "";

                        // bind result variables
                        mysqli_stmt_bind_result($stmt, $user_id, $name, $email_db, $hashed_password, $role);
                        if (mysqli_stmt_fetch($stmt)) {
                            if (password_verify($password, $hashed_password)) {
                                // password is correct, so start/reuse session
                                session_start();

                                // store data in session variables
                                $_SESSION["loggedin"] = true;
                                $_SESSION["user_id"]  = $user_id;
                                $_SESSION["name"]     = $name;
                                $_SESSION["role"]     = $role; // 'user' or 'admin'

                                // if ($_SESSION["role"] === "admin") {
                                //     header("location: ../admin/dashboard.php");
                                // } else {
                                //     header("location: ../index.php");
                                // }
                                header("location: ../index.php");
                                exit;
                            } else {
                                // display an error if password is incorrect
                                $password_err = "The password you entered was not valid.";
                            }
                        }
                    } else {
                        // display an error message if email does not exist
                        $email_err = "No account found with that email.";
                    }
                } else {
                    echo "Oops! Something went wrong. Please try again later.";
                }

                // close statement
                mysqli_stmt_close($stmt);
            }
        }

        // close connection
        mysqli_close($link);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="../styles.css">
</head>
<body class="w3-light-grey">
    <div class="wrapper w3-sand w3-border w3-round-large">
        <h2>Login</h2>
        <p>Please fill in your credentials to login.</p>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <!-- Email -->
            <div class="w3-container <?php echo (!empty($email_err)) ? 'has error' : ''; ?>">
                <label>Email</label>
                <input type="text" class="w3-input" name="email" value="<?php echo htmlspecialchars($email); ?>">
                <span class="w3-red"><?php echo $email_err; ?></span>
            </div>

            <!-- Password -->
            <div class="w3-container <?php echo (!empty($password_err)) ? 'has error' : ''; ?>">
                <label>Password</label>
                <input type="password" class="w3-input" name="password">
                <span class="w3-red"><?php echo $password_err; ?></span>
            </div>

            <div class="w3-container" style="margin-top: 15px;">
                <input type="submit" value="Login" class="w3-btn w3-purple">
            </div>
            <br>
            Don't have an account? <a href="register.php">Sign up now!</a>
        </form>
    </div>
</body>
</html>
