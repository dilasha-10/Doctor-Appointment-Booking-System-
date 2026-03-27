const form = document.getElementById("login-form");
const passwordInput = document.getElementById("password");
const passwordToggle = document.getElementById("password-toggle");
const roleCards = Array.from(document.querySelectorAll(".role-card"));
const roleInput = document.getElementById("role");
const roleError = document.getElementById("role-error");
const submitBtn = document.getElementById("submit-btn");

function setRole(role) {
  roleInput.value = role;
  roleCards.forEach((card) => {
    const isActive = card.dataset.role === role;
    card.setAttribute("aria-checked", String(isActive));
  });
  roleError.textContent = "";
  submitBtn.disabled = false;
}

passwordToggle.addEventListener("click", () => {
  const isHidden = passwordInput.type === "password";
  passwordInput.type = isHidden ? "text" : "password";
  passwordToggle.textContent = isHidden ? "Hide" : "Show";
  passwordToggle.setAttribute("aria-label", isHidden ? "Hide password" : "Show password");
});

roleCards.forEach((card) => {
  card.addEventListener("click", () => setRole(card.dataset.role));
});

form.addEventListener("submit", (event) => {
  if (!roleInput.value) {
    event.preventDefault();
    roleError.textContent = "Please select Patient or Doctor before signing in.";
    submitBtn.disabled = true;
    return;
  }

  if (!form.checkValidity()) {
    event.preventDefault();
    form.reportValidity();
    return;
  }

  event.preventDefault();

  const formData = new FormData(form);
  const payload = Object.fromEntries(formData.entries());

  // Demo-only submission behavior that confirms role is included.
  window.alert(`Log in payload ready:\n${JSON.stringify(payload, null, 2)}`);
});
