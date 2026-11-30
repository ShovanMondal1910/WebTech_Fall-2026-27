<?php

$name = $phone = $email = $username = $password = "";
$nameError = $phoneError = $emailError = $usernameError = $passwordError = "";

function validateName($name) {
    if ($name == "") {
        return "Name Required";
    }
    if (!preg_match("/^[\x{0980}-\x{09FF}a-zA-Z]+(?:[\s.\'-]+[\x{0980}-\x{09FF}a-zA-Z]+)*$/u", $name)) {
        return "Name must start with a letter and contain only letters, spaces or dots";
    }
    return "";
}

function validatePhone($phone) {
    if ($phone == "") {
        return "Phone Required";
    }
    if (!preg_match("/^(?:\+?88)?01[3-9]\d{8}$/", $phone)) {
        return "Enter a valid Bangladeshi phone number (e.g., 017xxxxxxxx)";
    }
    return "";
}

function validateEmail($email) {
    if ($email == "") {
        return "Email Required";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Enter a valid email address";
    }
    return "";
}

function validateUsername($username) {
    if ($username == "") {
        return "Username Required";
    }
    if (strlen($username) < 4) {
        return "Username must be at least 4 characters";
    }
    if (!preg_match("/^[a-zA-Z0-9_]+$/", $username)) {
        return "Username may only contain letters, numbers, and underscores";
    }
    return "";
}

function validatePassword($password) {
    if ($password == "") {
        return "Password Required";
    }
    if (strlen($password) < 6) {
        return "Password must be at least 6 characters";
    }
    return "";
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $name     = trim($_POST["name"]     ?? "");
    $phone    = trim($_POST["phone"]    ?? "");
    $email    = trim($_POST["email"]    ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"]      ?? "";

    $nameError     = validateName($name);
    $phoneError    = validatePhone($phone);
    $emailError    = validateEmail($email);
    $usernameError = validateUsername($username);
    $passwordError = validatePassword($password);

    if ($nameError == "" && $phoneError == "" && $emailError == "" && $usernameError == "" && $passwordError == "") {
        header("Location: Login.php");
        exit();
    }
}
?>
