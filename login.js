document.addEventListener("DOMContentLoaded", function () {

    // -----------------------------
    // LOGIN FORM HANDLER
    // -----------------------------
    const loginBtn = document.getElementById("loginbtn");
    const loginForm = loginBtn?.closest("form");
    const loginMsg = document.getElementById("loginmessage");

    if (loginBtn && loginForm) {
        loginBtn.addEventListener("click", function (e) {
            e.preventDefault();

            const userName = document.getElementById("olduser")?.value.trim();
            const password = document.getElementById("oldpassword")?.value.trim();

            loginMsg.textContent = "";

            if (!userName || !password) {
                loginMsg.textContent = "Enter both username/email and password!";
                loginMsg.style.color = "red";
                return;
            }

            // allow PHP to handle authentication
            loginForm.submit();
        });
    }

    // -----------------------------
    // PASSWORD TOGGLE (LOGIN ONLY)
    // -----------------------------
    const togglePassword = document.getElementById("togglePassword");
    const passwordInput = document.getElementById("oldpassword");

    if (togglePassword && passwordInput) {
        togglePassword.addEventListener("click", function () {
            const isHidden = passwordInput.type === "password";

            passwordInput.type = isHidden ? "text" : "password";
            togglePassword.textContent = isHidden ? "🙈" : "👁️";
        });
    }

});