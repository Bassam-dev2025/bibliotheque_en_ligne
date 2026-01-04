document.addEventListener("DOMContentLoaded", () => {
    setTimeout(() => {
        const msg1 = document.getElementById("error-message");
        if (msg1) msg1.style.display = "none";

        const msg2 = document.getElementById("error_msessage");
        if (msg2) msg2.style.display = "none";
    }, 5000);
});



