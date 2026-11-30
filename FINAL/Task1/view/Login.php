<?php
include __DIR__ . "/../controller/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In Page</title>
    <link rel="stylesheet" href="../view/cs/Design.css">
    <script src="../view/js/login_validation.js" defer></script>
</head>

<body>
    <h1>Log In Page</h1>
    <form id="loginForm" method="post" action="" onsubmit="return validateLoginForm()">

        <label for="username">Username</label>
        <input type="text" id="username" name="username"
               placeholder="Enter your username"
               value="<?php echo htmlspecialchars($UserName); ?>">
        <p id="UsernameError" class="error"></p>
        <span class="error"><?php echo $UserNameError; ?></span>

        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               placeholder="Enter your password">
        <p id="PasswordError" class="error"></p>
        <span class="error"><?php echo $PasswordError; ?></span>

        <input type="submit" id="submit" value="Log In">

    </form>
</body>

</html>
