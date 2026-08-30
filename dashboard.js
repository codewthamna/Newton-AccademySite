// ---------- Sidebar ----------
const sidebar = document.getElementById("sidebar");
const overlay = document.getElementById("overlay");
const opnUserInfo = document.getElementById("account-toggle"); // button to opn accounts options
const AccMenu = document.getElementById("account-submenu"); // Links of logout and profile


function openSidebar(){
  sidebar.classList.add("active");
  overlay.classList.add("show");
}
function closeSidebar(){
  sidebar.classList.remove("active");
  overlay.classList.remove("show");
}
document.getElementById("menu-btn").addEventListener("click", openSidebar);
document.getElementById("sidebar-toggle").addEventListener("click", closeSidebar);
overlay.addEventListener("click", closeSidebar);

// ---------- Top-nav dropdowns (notifications / settings / profile) ----------
const navItems = document.querySelectorAll(".nav-item");

function closeAllDropdowns(except){
  navItems.forEach(item => {
    const dd = item.querySelector(".dropdown");
    if (dd && dd !== except) dd.classList.remove("open");
  });
}

navItems.forEach(item => {
  const trigger = item.querySelector("button");
  const dropdown = item.querySelector(".dropdown");

  trigger.addEventListener("click", (e) => {
    e.stopPropagation();
    const isOpen = dropdown.classList.contains("open");
    closeAllDropdowns();
    dropdown.classList.toggle("open", !isOpen);
  });

  // clicking inside the dropdown shouldn't close it immediately
  dropdown.addEventListener("click", (e) => e.stopPropagation());
});

// click anywhere else closes open dropdowns
document.addEventListener("click", () => closeAllDropdowns());

// Escape key closes dropdowns + sidebar
document.addEventListener("keydown", (e) => {
  if (e.key === "Escape"){
    closeAllDropdowns();
    closeSidebar();
  }
});

// ---------- Quick-summary cards -> placeholder navigation ----------
document.querySelectorAll(".card").forEach(card => {
  card.addEventListener("click", () => {
    const label = card.querySelector(".card-label").textContent;
    console.log(`Navigate to detail page for: ${label}`);
    // Replace with real navigation, e.g. window.location.href = "/students"
  });
});

// ---------- Quick action tiles -> placeholder navigation ----------
document.querySelectorAll(".action-tile").forEach(tile => {
  tile.addEventListener("click", () => {
    console.log(`Quick action: ${tile.textContent.trim()}`);
  });
});

opnUserInfo.addEventListener("click", (e) => {
  e.preventDefault();
  opnUserInfo.classList.toggle("open");
  AccMenu.classList.toggle("open");
});