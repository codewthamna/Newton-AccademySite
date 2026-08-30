document.addEventListener('DOMContentLoaded', () => {

 
  const sidebar = document.getElementById('sidebar');
  const menuBtn = document.getElementById('menu-btn');
  const sidebarToggle = document.getElementById('sidebar-toggle');
  const overlay = document.getElementById('overlay');
  const opnUserInfo = document.getElementById("account-toggle"); // button to opn accounts options
  const AccMenu = document.getElementById("account-submenu"); // Links of logout and profile


  function openSidebar() {
    sidebar.classList.add('active');
    overlay.classList.add('active');
  }

  function closeSidebar() {
    sidebar.classList.remove('active');
    overlay.classList.remove('active');
  }

  menuBtn.addEventListener('click', openSidebar);
  sidebarToggle.addEventListener('click', closeSidebar);
  overlay.addEventListener('click', () => {
    closeSidebar();
    closeAllDropdowns();
  });

  /* =========================================================
     NAV DROPDOWNS
  ========================================================= */
  const navItems = document.querySelectorAll('.nav-item');

  function closeAllDropdowns() {
    document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('active'));
  }

  navItems.forEach(item => {
    const trigger = item.querySelector('button');
    const dropdown = item.querySelector('.dropdown');

    trigger.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = dropdown.classList.contains('active');
      closeAllDropdowns();
      if (!isOpen) dropdown.classList.add('active');
    });
  });

  document.addEventListener('click', closeAllDropdowns);



  // toggle account dropdown — one listener, toggles both the button and the menu
opnUserInfo.addEventListener("click", (e) => {
  e.preventDefault();
  opnUserInfo.classList.toggle("open");
  AccMenu.classList.toggle("open");
});

});