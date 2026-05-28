// assets/js/auth.js

document.addEventListener("DOMContentLoaded", function () {
    const btnLogIn = document.getElementById("btnLogIn");
    const btnSignUp = document.getElementById("btnSignUp");
    const googleBtn = document.getElementById("googleBtn");

    // --- MANUAL LOGIN ---
    if (btnLogIn) {
        btnLogIn.addEventListener("click", function () {
            const data = {
                role: document.getElementById("role").value,
                email: document.getElementById("email").value,
                password: document.getElementById("password").value
            };

            if (!data.email || !data.password) {
                alert("Please fill in email and password.");
                return;
            }

            // Relative path para dili mag-404
            axios.post("../routes/api.php?action=manual_login", data)
                .then(response => {
                    if (response.data.status === "success") {
                        alert("Login Successful!");
                        window.location.href = "dashboard.php"; // usba kung unsa imong main page
                    } else {
                        alert("Login Error: " + response.data.message);
                    }
                })
                .catch(error => {
                    console.error("Login error:", error);
                    alert("An error occurred during login.");
                });
        });
    }

    // --- MANUAL SIGN UP ---
    if (btnSignUp) {
        btnSignUp.addEventListener("click", function () {
            const data = {
                role: document.getElementById("role").value,
                name: document.getElementById("name").value,
                email: document.getElementById("email").value,
                password: document.getElementById("password").value
            };

            if (!data.name || !data.email || !data.password) {
                alert("Please fill in all fields for Sign Up.");
                return;
            }

            // Relative path para dili mag-404
            axios.post("../routes/api.php?action=manual_signup", data)
                .then(response => {
                    if (response.data.status === "success") {
                        alert("Sign up successful! You can now log in.");
                    } else {
                        alert("Sign up error: " + response.data.message);
                    }
                })
                .catch(error => {
                    console.error("Sign up error:", error);
                    alert("An error occurred during signup.");
                });
        });
    }

    // --- GOOGLE OAUTH LOGIN ---
    if (googleBtn) {
        googleBtn.addEventListener("click", function () {
            // I-replace og dummy payload o sumpayi sa imong tinuod nga Google Client OAuth configuration trigger
            const dummyGoogleData = {
                email: document.getElementById("email").value || "googleuser@evsu.edu.ph",
                name: document.getElementById("name").value || "Google User"
            };

            // Relative path para dili mag-404
            axios.post("../routes/api.php?action=oauth_login", dummyGoogleData)
                .then(response => {
                    if (response.data.status === "success") {
                        alert("Google Login Successful!");
                        window.location.href = "dashboard.php";
                    } else {
                        alert("Google Login Error: " + response.data.message);
                    }
                })
                .catch(error => {
                    console.error("Google login error:", error);
                });
        });
    }
});