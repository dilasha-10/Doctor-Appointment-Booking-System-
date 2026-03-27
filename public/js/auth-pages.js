const forgotForm = document.getElementById("forgot-form");
const resetNotice = document.getElementById("reset-notice");

if (forgotForm && resetNotice) {
  forgotForm.addEventListener("submit", (event) => {
    event.preventDefault();
    const data = new FormData(forgotForm);
    const identifier = String(data.get("identifier") || "").trim();

    if (!identifier) {
      resetNotice.textContent = "Please enter your email or phone number.";
      return;
    }

    resetNotice.textContent = `Reset link sent to ${identifier}. Please check your inbox.`;
  });
}
