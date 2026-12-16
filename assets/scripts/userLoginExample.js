// GOOGLE GEMINI GENERATED CODE FOR DEMONSTARTION PURPOSES ONLY!!!
fetch('study_snyc.php')
    .then(response => response.json())
    .then(data => {
        console.log('Data from study_snyc.php:', data);
    });
// Hardcoded mock user database for the demo
const mockUsers = {
    "30271234": { password: "password" },
    "30275678": { password: "different" }
};

document.addEventListener("DOMContentLoaded", function () {
    const loginForm = document.getElementById('loginForm');
    const loginPrompt = document.getElementById('loginPrompt');

    loginForm.addEventListener('submit', function (event) {
        event.preventDefault();

        const usernameInput = document.getElementById('username').value.trim();
        const passwordInput = document.getElementById('password').value;

        // Check both username existence and password match in one condition
        if (mockUsers.hasOwnProperty(usernameInput) && mockUsers[usernameInput].password === passwordInput) {
            window.location.href = "pages/home.php"; // Redirect to the home page
        } else {
            console.log("Incorrect credentials, check carefully");

            if (!document.getElementById("loginError")) {
                const errorContainer = document.createElement("div");
                errorContainer.id = "loginError";
                errorContainer.classList.add("login-error", "font-bold");
                errorContainer.textContent = "Incorrect ID or Password. Try again :(";

                loginPrompt.appendChild(errorContainer);
            }
        }
    });
});