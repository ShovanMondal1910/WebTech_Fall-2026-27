function collect_doctor_data() {
    let validName     = validateDoctorName();
    let validPhone    = validatePhone();
    let validEmail    = validateEmail();
    let validUsername = validateUsername();
    let validPassword = validatePassword();

    return validName && validPhone && validEmail && validUsername && validPassword;
}

function validateDoctorName() {
    let name  = document.getElementById("name").value.trim();
    let Error = document.getElementById("nameError");

    if (name === "") {
        Error.innerHTML = "Enter doctor name";
        return false;
    } else if (name.length < 3) {
        Error.innerHTML = "Doctor name must be at least 3 characters";
        return false;
    } else {
        Error.innerHTML = "";
        return true;
    }
}

function validatePhone() {
    let phone = document.getElementById("phone").value.trim();
    let Error = document.getElementById("PhoneError");

    if (phone === "") {
        Error.innerHTML = "Enter phone number";
        return false;
    } else if (!phone.startsWith("01")) {
        Error.innerHTML = "Phone number must start with 01";
        return false;
    } else if (phone.length < 11) {
        Error.innerHTML = "Phone number must be at least 11 digits";
        return false;
    } else {
        Error.innerHTML = "";
        return true;
    }
}

function validateEmail() {
    let email   = document.getElementById("email").value.trim();
    let Error   = document.getElementById("EmailError");
    let pattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    if (email === "") {
        Error.innerHTML = "Enter email address";
        return false;
    } else if (!pattern.test(email)) {
        Error.innerHTML = "Enter a valid email address (e.g., name@example.com)";
        return false;
    } else {
        Error.innerHTML = "";
        return true;
    }
}

function validateUsername() {
    let username = document.getElementById("username").value.trim();
    let Error    = document.getElementById("UsernameError");

    if (username === "") {
        Error.innerHTML = "Enter username";
        return false;
    } else if (username.length < 4) {
        Error.innerHTML = "Username must be at least 4 characters";
        return false;
    } else {
        Error.innerHTML = "";
        return true;
    }
}

function validatePassword() {
    let password = document.getElementById("password").value;
    let Error    = document.getElementById("PasswordError");

    if (password === "") {
        Error.innerHTML = "Enter password";
        return false;
    } else if (password.length < 6) {
        Error.innerHTML = "Password must be at least 6 characters";
        return false;
    } else {
        Error.innerHTML = "";
        return true;
    }
}
