document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("loginForm");
    const msg = document.getElementById("message");

    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        msg.textContent = ""; 

        const email = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value;

        if (!email || !password) {
            msg.textContent = "Please fill all fields.";
            return;
        }

        try {
            const res = await fetch("login.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ email, password })
            });

            const data = await res.json();

            if (data.success) {
                msg.style.color = "green";
                msg.textContent = "Login successful! Redirecting...";

                setTimeout(() => {
                    window.location.href = "index.html";
                }, 1200);
            } else {
                msg.style.color = "red";
                msg.textContent = data.message;
            }

        } catch (err) {
            msg.style.color = "red";
            msg.textContent = "Server error. Please try again.";
        }
    });
});
