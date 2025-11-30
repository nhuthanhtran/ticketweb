<?php
    session_start();

    // Check login
    if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
        header("location: login.php");
        exit;
    }

    // include config
    require_once "../config.php";

    // vars
    $new_password = $confirm_password = "";
    $new_password_err = $confirm_password_err = "";

    // process form
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // new password validation
        if (empty(trim($_POST["new_password"]))) {
            $new_password_err = "Please enter the new password.";
        } elseif (strlen(trim($_POST["new_password"])) < 6) {
            $new_password_err = "Password must have at least 6 characters.";
        } else {
            $new_password = trim($_POST["new_password"]);
        }

        // confirm password validation
        if (empty(trim($_POST["confirm_password"]))) {
            $confirm_password_err = "Please confirm password.";
        } else {
            $confirm_password = trim($_POST["confirm_password"]);
            if (empty($new_password_err) && $new_password !== $confirm_password) {
                $confirm_password_err = "Password did not match.";
            }
        }

        // update db
        if (empty($new_password_err) && empty($confirm_password_err)) {

            $sql = "UPDATE users SET password = ? WHERE user_id = ?";

            if ($stmt = mysqli_prepare($link, $sql)) {

                mysqli_stmt_bind_param($stmt, "si", $param_password, $param_id);

                $param_password = password_hash($new_password, PASSWORD_DEFAULT);
                $param_id = $_SESSION["user_id"];

                if (mysqli_stmt_execute($stmt)) {
                    session_destroy();
                    header("location: login.php");
                    exit;
                } else {
                    echo "Oops! Something went wrong. Please try again later.";
                }

                mysqli_stmt_close($stmt);
            }
        }

        mysqli_close($link);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <style>
        body { font: 14px sans-serif; }
        .wrapper { width: 350px; padding: 20px;}
    </style>
</head>
<body class="w3-light-grey">
    <div class="wrapper w3-sand w3-border">
        <h2>Reset Password</h2>
        <p>Please fill in this form to reset your password</p>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="w3-container <?php echo (!empty($new_password_err)) ? 'has error' : ''; ?>">
                <label>New Password</label>
                <input type="password" class="w3-input" name="new_password" value="<?php echo $new_password; ?>" >
                <span class="w3-red"><?php echo $new_password_err; ?></span>
            </div>

            <div class="w3-container <?php echo (!empty($confirm_password_err)) ? 'has error' : ''; ?>">
                <label>Confirm Password</label>
                <input type="password" class="w3-input" name="confirm_password" value="<?php echo $confirm_password; ?>">
                <span class="w3-red"><?php echo $confirm_password_err; ?></span>
            </div>

            <div class="w3-container">
                <input type="submit" value="Submit" class="btn btn-primary">
                <a class="btn btn-link" href="welcome.php">Cancel</a>
            </div>
        </form>
    </div>
    
</body>
</html>