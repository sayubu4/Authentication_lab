// register.js

document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("registerForm");

    form.addEventListener("submit", function (e) {
        e.preventDefault(); // stop normal submission

        // Collect values
        const fullname = document.getElementById("fullname").value.trim();
        const email    = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value.trim();
        const country  = document.getElementById("country").value.trim();
        const city     = document.getElementById("city").value.trim();
        const contact  = document.getElementById("contact").value.trim();

        // === Validation (client-side) ===
        if (fullname.length < 3) {
            alert("Full name must be at least 3 characters.");
            return;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            alert("Enter a valid email address.");
            return;
        }

        if (password.length < 6) {
            alert("Password must be at least 6 characters long.");
            return;
        }

        const phoneRegex = /^[0-9]{7,15}$/;
        if (!phoneRegex.test(contact)) {
            alert("Enter a valid phone number (7–15 digits).");
            return;
        }

        // === Send data via Fetch ===
        fetch("../actions/register_user_action.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: new URLSearchParams({
                fullname: fullname,
                email: email,
                password: password,
                country: country,
                city: city,
                contact: contact
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                alert(data.message);
                window.location.href = "login.php"; // redirect to login
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Something went wrong. Please try again.");
        });
    });
});
