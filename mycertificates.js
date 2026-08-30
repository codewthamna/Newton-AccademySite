document.addEventListener('DOMContentLoaded', () => {

  /* =========================================================
     SIDEBAR (same pattern as the rest of the site)
  ========================================================= */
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
     CERTIFICATE VIEW — reveal on card + fullscreen modal
  ========================================================= */
  const modal = document.getElementById('cert-modal');
  const modalImg = document.getElementById('cert-modal-img');
  const modalDownload = document.getElementById('cert-modal-download');
  const modalClose = document.getElementById('cert-modal-close');

  function openModal(imgSrc, downloadHref, downloadName) {
    modalImg.src = imgSrc;
    modalDownload.href = downloadHref;
    modalDownload.setAttribute('download', downloadName);
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    modal.classList.remove('active');
    document.body.style.overflow = '';
  }

  modalClose.addEventListener('click', closeModal);
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeModal();
  });

  document.querySelectorAll('.cert-card').forEach(card => {
    const frame = card.querySelector('.cert-frame');
    const img = frame.querySelector('img');
    const viewBtn = card.querySelector('.view-cert-btn');
    const downloadBtn = card.querySelector('.download-cert-btn');

    // "View Certificate" reveals the full image inline AND opens the fullscreen modal
    viewBtn.addEventListener('click', () => {
      frame.dataset.state = 'open';
      openModal(
        img.getAttribute('src'),
        downloadBtn.getAttribute('href'),
        downloadBtn.getAttribute('download')
      );
    });

    // clicking the half-hidden preview itself does the same thing
    frame.addEventListener('click', () => {
      if (frame.dataset.state !== 'open') {
        viewBtn.click();
      }
    });
  });


  // toggle account dropdown — one listener, toggles both the button and the menu
opnUserInfo.addEventListener("click", (e) => {
  e.preventDefault();
  opnUserInfo.classList.toggle("open");
  AccMenu.classList.toggle("open");
});

}); 