function validateLogin() {

    const email = $("#emailInput").val();
    const password = $("#password").val();

    if (email.trim() === "") {
        alert("Please enter your email.");
        return false;
    }

    if (password.trim() === "") {
        alert("Please enter your password.");
        return false;
    }

    return true;
}

const params = new URLSearchParams(window.location.search);

const error = params.get("error");

if (error === "noaccount") {
    alert("Account does not exist.");
}

if (error === "wrongpassword") {
    alert("Incorrect password.");
}

if (error === "emailexists") {
    alert("Email already exists.");
}

const username = params.get("username");

if (username) {
    $("#welcometext")
        .hide()
        .text(`Welcome back, ${username}!`)
        .fadeIn(800);
}