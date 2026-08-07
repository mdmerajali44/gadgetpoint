document.addEventListener("DOMContentLoaded", function () {
    const loginForm = document.getElementById("loginForm");

    const emailInput = document.getElementById("email");
    const passwordInput = document.getElementById("password");

    const emailError = document.getElementById("emailError");
    const passwordError = document.getElementById("passwordError");

    const passwordToggle = document.getElementById("passwordToggle");
    const passwordIcon = document.getElementById("passwordIcon");

    const loginButton = document.getElementById("loginButton");
    const buttonText = document.getElementById("buttonText");
    const buttonIcon = document.getElementById("buttonIcon");

    // Show and hide password
    passwordToggle.addEventListener("click", function () {
        const isPassword = passwordInput.type === "password";

        passwordInput.type = isPassword ? "text" : "password";

        passwordIcon.classList.toggle("fa-eye", !isPassword);
        passwordIcon.classList.toggle("fa-eye-slash", isPassword);

        passwordToggle.setAttribute(
            "aria-label",
            isPassword ? "Hide password" : "Show password"
        );
    });

    // Remove error while typing
    emailInput.addEventListener("input", function () {
        clearInputError(emailInput, emailError);
    });

    passwordInput.addEventListener("input", function () {
        clearInputError(passwordInput, passwordError);
    });

    // Form validation
    loginForm.addEventListener("submit", function (event) {
        let isValid = true;

        clearInputError(emailInput, emailError);
        clearInputError(passwordInput, passwordError);

        const email = emailInput.value.trim();
        const password = passwordInput.value.trim();

        if (email === "") {
            showInputError(
                emailInput,
                emailError,
                "User email is required."
            );

            isValid = false;
        } else if (!isValidEmail(email)) {
            showInputError(
                emailInput,
                emailError,
                "Please enter a valid email address."
            );

            isValid = false;
        }

        if (password === "") {
            showInputError(
                passwordInput,
                passwordError,
                "Password is required."
            );

            isValid = false;
        } else if (password.length < 6) {
            showInputError(
                passwordInput,
                passwordError,
                "Password must be at least 6 characters."
            );

            isValid = false;
        }

        if (!isValid) {
            event.preventDefault();
            return;
        }

        // Loading button
        loginButton.disabled = true;
        buttonText.textContent = "Logging in...";

        buttonIcon.className = "fa-solid fa-spinner fa-spin";
    });

    function showInputError(input, errorElement, message) {
        input.classList.add("input-error");
        errorElement.textContent = message;
    }

    function clearInputError(input, errorElement) {
        input.classList.remove("input-error");
        errorElement.textContent = "";
    }

    function isValidEmail(email) {
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        return emailPattern.test(email);
    }
});