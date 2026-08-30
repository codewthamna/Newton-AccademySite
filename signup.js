document.addEventListener("DOMContentLoaded", function () {
    const btn = document.getElementById("signupbtn");

    btn.addEventListener("click", function () {
        const userName = document.getElementById("newusername").value.trim();
        const email = document.getElementById("newuseremail").value.trim();
        const password = document.getElementById("newuserpassword").value.trim();
        const msg = document.getElementById("signupmsg");

        msg.textContent = "";

        if (!userName || !email || !password) {
            msg.textContent = "Please fill all fields!";
            return;
        }

        // ❌ DO NOT preventDefault
        // ❌ DO NOT manually submit

        btn.closest("form").submit();
    });
});
document.addEventListener("DOMContentLoaded", function () {
    const toggle = document.getElementById("togglePassword");
    const input = document.getElementById("newuserpassword");

    if (!toggle || !input) return;

    toggle.addEventListener("click", function () {
        if (input.type === "password") {
            input.type = "text";
            toggle.textContent = "🙈";
        } else {
            input.type = "password";
            toggle.textContent = "👁️";
        }
    });
});