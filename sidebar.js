// sidebar.js — single clean version
const sidebar = document.getElementById("sidebar");
const openBtn = document.getElementById("menuToggle");   // the logo/nav link
const closeBtn = document.getElementById("sidebar-toggle"); // button inside sidebar
const opnUserInfo = document.getElementById("account-toggle"); // button to opn accounts options
const AccMenu = document.getElementById("account-submenu"); // Links of logout and profile

// Open sidebar
openBtn.addEventListener("click", (e) => {
  e.preventDefault();
  sidebar.classList.add("active");
});

// Close sidebar (button inside sidebar)
closeBtn.addEventListener("click", () => {
  sidebar.classList.remove("active");
});

// toggle account dropdown — one listener, toggles both the button and the menu
opnUserInfo.addEventListener("click", (e) => {
  e.preventDefault();
  opnUserInfo.classList.toggle("open");
  AccMenu.classList.toggle("open");
});