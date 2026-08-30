document.addEventListener("DOMContentLoaded", function () {

    const toggle1 = document.getElementById("togglePassword1");
    const input1 = document.getElementById("newpassword1");

    const toggle2 = document.getElementById("togglePassword2");
    const input2 = document.getElementById("newpassword2");

    if (!toggle1 || !input1 || !toggle2 || !input2) {
        return;
    }

    toggle1.addEventListener("click", function () {

        if (input1.type === "password") {
            input1.type = "text";
            toggle1.textContent = "🙈";
        } else {
            input1.type = "password";
            toggle1.textContent = "👁️";
        }

    });

    toggle2.addEventListener("click", function () {

        if (input2.type === "password") {
            input2.type = "text";
            toggle2.textContent = "🙈";
        } else {
            input2.type = "password";
            toggle2.textContent = "👁️";
        }

    });

});