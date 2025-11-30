<?php
    require_once "../config.php";

    // define variables and initialize with empty values
    $display_name = $email = $password = $confirm_password = $role = $verification_code = "";
    $display_name_err = $email_err = $password_err = $confirm_password_err = $role_err = $verification_err = "";

    // case-sensitive employee verification code
    $employee_code = "ggcITEC4450"; 

    // processing form data when form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Display Name 
        if (empty(trim($_POST["display_name"]))) {
            $display_name_err = "Please enter your display name.";
        } else {
            $display_name = trim($_POST["display_name"]);
        }

        // Email 
        if (empty(trim($_POST["email"]))) {
            $email_err = "Please enter your email.";
        } else {
            // prepare a select statement to check if email already exists
            $sql = "SELECT user_id FROM users WHERE email = ?";

            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "s", $param_email);
                $param_email = trim($_POST["email"]);

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_store_result($stmt);

                    if (mysqli_stmt_num_rows($stmt) == 1) {
                        $email_err = "This email is already registered.";
                    } else {
                        $email = trim($_POST["email"]);
                    }
                } else {
                    echo "Oops! Something went wrong. Please try again later.";
                }
                mysqli_stmt_close($stmt);
            }
        }

        // Password
        if (empty(trim($_POST["password"]))) {
            $password_err = "Please enter a password.";
        } elseif (strlen(trim($_POST["password"])) < 6) {
            $password_err = "Password must have at least 6 characters.";
        } else {
            $password = trim($_POST["password"]);
        }

        // Confirm Password
        if (empty(trim($_POST["confirm_password"]))) {
            $confirm_password_err = "Please confirm password.";
        } else {
            $confirm_password = trim($_POST["confirm_password"]);
            if (empty($password_err) && ($password != $confirm_password)) {
                $confirm_password_err = "Passwords did not match.";
            }
        }

        // Role (customer or employee)
        if (empty($_POST["role"])) {
            $role_err = "Please select a role.";
        } else {
            $role = $_POST["role"]; 
            if ($role !== "user" && $role !== "admin") {
                $role_err = "Invalid role selected.";
            }
        }

        // Employee verification code (only if employee)
        if ($role === "admin") {
            if (empty(trim($_POST["verification_code"]))) {
                $verification_err = "Please enter the employee verification code.";
            } else {
                $verification_code = trim($_POST["verification_code"]);
                if ($verification_code !== $employee_code) {
                    $verification_err = "Invalid employee verification code.";
                }
            }
        }

        // check input errors before inserting into database
        if (empty($display_name_err) && empty($email_err) && empty($password_err) &&
            empty($confirm_password_err) && empty($role_err) && empty($verification_err)) {

            // prepare an insert statement
            $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";

            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "ssss", $param_name, $param_email, $param_password, $param_role);

                // set parameters
                $param_name     = $display_name;
                $param_email    = $email;
                $param_password = password_hash($password, PASSWORD_DEFAULT);
                $param_role     = $role;

                // attempt to execute the prepared statement
                if (mysqli_stmt_execute($stmt)) {
                    // redirect to login page
                    header("location: login.php");
                    exit;
                } else {
                    echo "Something went wrong. Please try again later.";
                }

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
    <title>Register</title>

    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="../styles.css">
</head>

<body class="w3-light-grey">
    <div class="wrapper w3-sand w3-border w3-round-large">

        <h2 class="w3-center">Sign Up</h2>
        <p class="w3-center">Please fill in this form to create an account.</p>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

            <!-- Display Name -->
            <div class="w3-container <?php echo (!empty($display_name_err)) ? 'has error' : ''; ?>">
                <label>Display Name</label>
                <input type="text" class="w3-input" name="display_name" value="<?php echo htmlspecialchars($display_name); ?>">
                <span class="w3-red"><?php echo $display_name_err; ?></span>
            </div>

            <!-- Email -->
            <div class="w3-container <?php echo (!empty($email_err)) ? 'has error' : ''; ?>">
                <label>Email</label>
                <input type="text" class="w3-input" name="email" value="<?php echo htmlspecialchars($email); ?>">
                <span class="w3-red"><?php echo $email_err; ?></span>
            </div>

            <!-- Password -->
            <div class="w3-container <?php echo (!empty($password_err)) ? 'has error' : ''; ?>">
                <label>Password</label>
                <input type="password" class="w3-input" name="password" value="<?php echo htmlspecialchars($password); ?>">
                <span class="w3-red"><?php echo $password_err; ?></span>
            </div>

            <!-- Confirm Password -->
            <div class="w3-container <?php echo (!empty($confirm_password_err)) ? 'has error' : ''; ?>">
                <label>Confirm Password</label>
                <input type="password" class="w3-input" name="confirm_password" value="<?php echo htmlspecialchars($confirm_password); ?>">
                <span class="w3-red"><?php echo $confirm_password_err; ?></span>
            </div>

            <!-- Role -->
            <div class="w3-container <?php echo (!empty($role_err)) ? 'has error' : ''; ?>">
                <label>Role</label>
                <select name="role" class="w3-select" onchange="toggleVerification()">
                    <option value="" disabled <?php echo ($role === "") ? "selected" : ""; ?>>Select role</option>
                    <option value="user" <?php echo ($role === "user") ? "selected" : ""; ?>>Customer</option>
                    <option value="admin" <?php echo ($role === "admin") ? "selected" : ""; ?>>Employee</option>
                </select>
                <span class="w3-red"><?php echo $role_err; ?></span>
            </div>

            <!-- Employee Verification Code -->
            <div class="w3-container <?php echo (!empty($verification_err)) ? 'has error' : ''; ?>" 
                id="verification-container" 
                style="<?php echo ($role === 'employee') ? '' : 'display:none;'; ?>">
                <label>Employee Verification Code</label>
                <input type="text" class="w3-input" name="verification_code" value="<?php echo htmlspecialchars($verification_code); ?>">
                <span class="w3-red"><?php echo $verification_err; ?></span>
            </div>

            
            <div class="w3-center" style="margin-top: 15px;">
                <input type="submit" value="Submit" class="w3-button w3-blue">
                <input type="reset" value="Reset" class="w3-button w3-gray">
            </div>

            <div class="w3-center" style="margin-top: 10px;">
                Already have an account? <a href="login.php">Login here!</a>
            </div>

        </form>
    </div>

    <script>
        function toggleVerification() {
            var role = document.querySelector('select[name="role"]').value;
            var box  = document.getElementById('verification-container');
            box.style.display = (role === 'admin') ? '' : 'none';
        }
    </script>
</body>
</html>