// GOOGLE GEMINI GENERATED CODE FOR DEMONSTARTION PURPOSES ONLY!!!

// Hardcoded mock user database for the front-end demo
const mockUsers = {
    "30271234": { password: "password", theme: "light" },
    "30275678": { password: "different", theme: "dark" }
};

document.addEventListener("DOMContentLoaded", function () {
    const loginForm = document.getElementById('loginForm');
    const loginPrompt = document.getElementById('loginPrompt');

    loginForm.addEventListener('submit', function (event) {
        event.preventDefault();

        const usernameInput = document.getElementById('username').value.trim();
        const passwordInput = document.getElementById('password').value;

        if (mockUsers.hasOwnProperty(usernameInput) && mockUsers[usernameInput].password === passwordInput) {
            // Backend teammate will replace this with PHP $_SESSION['user_id'] & $_SESSION['theme']
            window.location.href = "pages/home.html";
        } else {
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