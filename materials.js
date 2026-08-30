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

  /* =========================================================
     COURSE CATEGORY CARDS
     Both the whole card and the "Open" button do the same
     thing for now — replace openCourse() with real navigation
     (e.g. window.location, or rendering a video/materials list)
     once that feature is ready.
  ========================================================= */
  const courseCards = document.querySelectorAll('.stat-cards');

  function openCourse(courseName) {
    // Placeholder for now — wire this up to the real materials view later.
    console.log('Opening course materials for:', courseName);
  }

  courseCards.forEach(card => {
    const courseName = card.querySelector('.stat-label').textContent.trim();
    const openBtn = card.querySelector('.opncourse');

    card.addEventListener('click', () => openCourse(courseName));

    // keyboard support since the card is a div with role="button"
    card.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        openCourse(courseName);
      }
    });

    // stop the button click from double-firing the card's own click handler
    openBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      openCourse(courseName);
    });
  });


  opnUserInfo.addEventListener("click", (e) => {
  e.preventDefault();
  opnUserInfo.classList.toggle("open");
  AccMenu.classList.toggle("open");
});

});