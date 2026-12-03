const form = document.getElementById("verifyForm");
const codeInput = document.getElementById("code");
const button = document.getElementById("verifyButton");
const message = document.getElementById("message");

// Allow only letters and numbers
codeInput.addEventListener("input", () => {
    codeInput.value = codeInput.value
        .replace(/[^a-zA-Z0-9]/g, "")
        .toUpperCase()
        .slice(0, 6);
});

form.addEventListener("submit", async (event) => {
    event.preventDefault();

    const code = codeInput.value.trim();

    message.className = "message";
    message.textContent = "";

    if (code.length !== 6) {
        message.className = "message error";
        message.textContent = "Please enter a 6-character code.";
        return;
    }

    button.disabled = true;
    button.textContent = "Verifying...";

    try {
        const response = await fetch("verify.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                code: code
            })
        });

        const result = await response.json();

        if (result.success) {
            message.className = "message success";
            message.textContent = result.message;
        } else {
            message.className = "message error";
            message.textContent = result.message;
        }

    } catch (error) {
        message.className = "message error";
        message.textContent = "Unable to contact the verification server.";
    }

    button.disabled = false;
    button.textContent = "Verify Code";
});
