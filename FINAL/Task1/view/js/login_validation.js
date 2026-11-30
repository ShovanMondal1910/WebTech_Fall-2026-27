function validateLoginForm() {
    let validUsername = validateUsername();
    let validPassword = validatePassword();
    return validUsername && validPassword;
}

function validateUsername() {
    let username = document.getElementById("username").value.trim();
    let error    = document.getElementById("UsernameError");

    if (username === "") {
        error.innerHTML = "Username is required";
        return false;
    } else if (!/^[a-zA-Z0-9_]{4,20}$/.test(username)) {
        error.innerHTML = "Username must be 4-20 characters (letters, numbers, underscore)";
        return false;
    } else {
        error.innerHTML = "";
        return true;
    }
}

function validatePassword() {
    let password = document.getElementById("password").value;
    let error    = document.getElementById("PasswordError");

    if (password === "") {
        error.innerHTML = "Password is required";
        return false;
    } else if (password.length < 8) {
        error.innerHTML = "Password must be at least 8 characters";
        return false;
    } else if (!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/.test(password)) {
        error.innerHTML = "Password must include uppercase, lowercase, a number, and a special character";
        return false;
    } else {
        error.innerHTML = "";
        return true;
    }
}
