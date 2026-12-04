const authBtn = document.getElementById("auth-btn");
const profileLink = document.querySelector('.navbar-nav a[href="profile.html"]');
const themeToggle = document.getElementById("theme-toggle");

function syncNavigation() {
  const isLoggedIn = Boolean(localStorage.getItem("flightBookingToken"));

  if (authBtn) {
    authBtn.textContent = isLoggedIn ? "Logout" : "Login";
    authBtn.classList.toggle("is-logout", isLoggedIn);
    authBtn.setAttribute("aria-label", isLoggedIn ? "Log out" : "Log in");
  }

  if (profileLink) {
    profileLink.hidden = !isLoggedIn;
  }
}

if (authBtn) {
  authBtn.addEventListener("click", () => {
    if (localStorage.getItem("flightBookingToken")) {
      localStorage.removeItem("flightBookingToken");
      localStorage.removeItem("currentUser");
      window.location.href = "index.html";
      return;
    }

    window.location.href = `login.html?returnUrl=${encodeURIComponent(window.location.href)}`;
  });
}

if (themeToggle) {
  const themeIcon = themeToggle.querySelector("i");
  const savedTheme = localStorage.getItem("theme");
  const prefersDark = window.matchMedia?.("(prefers-color-scheme: dark)").matches;

  function applyTheme(isDark) {
    document.body.classList.toggle("dark-mode", isDark);
    themeIcon?.classList.toggle("fa-moon", !isDark);
    themeIcon?.classList.toggle("fa-sun", isDark);
    themeToggle.setAttribute("aria-label", isDark ? "Switch to light mode" : "Switch to dark mode");
  }

  applyTheme(savedTheme ? savedTheme === "dark" : Boolean(prefersDark));

  themeToggle.addEventListener("click", () => {
    const isDark = !document.body.classList.contains("dark-mode");
    applyTheme(isDark);
    localStorage.setItem("theme", isDark ? "dark" : "light");
  });
}

const currentPage = window.location.pathname.split("/").pop() || "index.html";
document.querySelectorAll(".navbar-nav .nav-link").forEach((link) => {
  const linkPage = link.getAttribute("href")?.split("/").pop();
  if (linkPage === currentPage) {
    link.classList.add("active");
    link.setAttribute("aria-current", "page");
  }
});

document.addEventListener("DOMContentLoaded", () => {
  document.body.classList.add("page-ready");
  syncNavigation();
});
syncNavigation();
