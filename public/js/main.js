// ══════════════════════════════════════════
// DocBook — Shared JS utilities
// Pure vanilla JS, no frameworks
// ══════════════════════════════════════════

// ── Show toast notification
// Usage: showToast('Done', 'success')
// Types: success | error | info
function showToast(message, type = "info") {
  let toast = document.getElementById("docbook-toast");

  if (!toast) {
    toast = document.createElement("div");
    toast.id = "docbook-toast";
    toast.className = "toast";
    document.body.appendChild(toast);
  }

  toast.textContent = message;
  toast.className = "toast " + type;

  // Trigger show
  requestAnimationFrame(() => {
    toast.classList.add("show");
  });

  // Auto hide after 3 seconds
  clearTimeout(toast._timer);
  toast._timer = setTimeout(() => {
    toast.classList.remove("show");
  }, 3000);
}

// ── Debounce
// Usage: input.addEventListener('input', debounce(fn, 300))
function debounce(fn, delay) {
  let timer;
  return function (...args) {
    clearTimeout(timer);
    timer = setTimeout(() => fn.apply(this, args), delay);
  };
}

// ── Format date
// '2025-03-25' → 'March 25, 2025'
function formatDate(str) {
  return new Date(str).toLocaleDateString("en-US", {
    year: "numeric",
    month: "long",
    day: "numeric",
  });
}

// ── Format time
// '10:00:00' → '10:00 AM'
function formatTime(str) {
  const [h, m] = str.split(":");
  const hour = parseInt(h);
  const ampm = hour >= 12 ? "PM" : "AM";
  const h12 = hour % 12 || 12;
  return `${h12}:${m} ${ampm}`;
}

// ── API call helper
// Usage: apiCall('/api/appointments/1/cancel', 'PATCH')
async function apiCall(url, method = "GET", body = null) {
  const opts = {
    method,
    headers: { "Content-Type": "application/json" },
  };

  if (body) opts.body = JSON.stringify(body);

  const res = await fetch(url, opts);
  const data = await res.json();

  if (!res.ok) {
    throw {
      status: res.status,
      message: data.message || "Something went wrong",
    };
  }

  return data;
}
