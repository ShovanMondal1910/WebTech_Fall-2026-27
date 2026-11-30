<?php
include __DIR__ . "/../controller/RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Doctor</title>
    <link rel="stylesheet" href="../view/cs/style.css">
    <script src="../view/js/add_doctor_validation.js" defer></script>
</head>

<body>
    <h1>Add Doctor</h1>
    <form id="doctorForm" action="" method="post" onsubmit="return collect_doctor_data()">

        <fieldset>
            <legend>Personal Information</legend>
            <table>
                <tr>
                    <td><label for="name">Name :</label></td>
                    <td>
                        <input type="text" name="name" id="name"
                            placeholder="Enter Full Name"
                            value="<?php echo htmlspecialchars($name); ?>">
                        <p id="nameError" class="Errors"></p>
                        <span class="Errors"><?php echo $nameError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="phone">Phone :</label></td>
                    <td>
                        <input type="text" name="phone" id="phone"
                            placeholder="Enter Contact Number (e.g., 017xxxxxxxx)"
                            value="<?php echo htmlspecialchars($phone); ?>">
                        <p id="PhoneError" class="Errors"></p>
                        <span class="Errors"><?php echo $phoneError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="email">Email Address :</label></td>
                    <td>
                        <input type="email" name="email" id="email"
                            placeholder="Enter Email Address"
                            value="<?php echo htmlspecialchars($email); ?>">
                        <p id="EmailError" class="Errors"></p>
                        <span class="Errors"><?php echo $emailError; ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>
        <br>

        <fieldset>
            <legend>Account Credentials</legend>
            <table>
                <tr>
                    <td><label for="username">Username :</label></td>
                    <td>
                        <input type="text" name="username" id="username"
                            placeholder="Choose a username"
                            value="<?php echo htmlspecialchars($username); ?>">
                        <p id="UsernameError" class="Errors"></p>
                        <span class="Errors"><?php echo $usernameError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="password">Password :</label></td>
                    <td>
                        <input type="password" name="password" id="password"
                            placeholder="Enter user password">
                        <p id="PasswordError" class="Errors"></p>
                        <span class="Errors"><?php echo $passwordError; ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>
        <br>

        <div class="button-group">
            <input type="submit" id="submit" value="Add Doctor">
            <input type="reset" id="reset" value="Reset">
        </div>

    </form>
</body>
</html>
