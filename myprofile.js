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
     NAV DROPDOWNS (notifications / profile)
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
     SMALL TOAST HELPER (front-end only feedback,
     swap this for a real API/PHP call later)
  ========================================================= */
  //A toast is just a small temporary message that appears on the screen.
  function showToast(message) {
    let toast = document.getElementById('toast');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'toast';
      toast.className = 'toast';
      document.body.appendChild(toast);
    }
    toast.textContent = message;
    toast.classList.add('show');
    clearTimeout(showToast._t);
    showToast._t = setTimeout(() => toast.classList.remove('show'), 2200);
  }

  /* =========================================================
     EDIT PROFILE — toggle between display card and form
  ========================================================= */
  const infoView = document.getElementById('info-view');
  const infoEdit = document.getElementById('info-edit');
  const editBtn = document.getElementById('edit-profile-btn');
  const cancelEditBtn = document.getElementById('cancel-edit-btn');
  const editForm = document.getElementById('edit-form');

  editBtn.addEventListener('click', () => {
    infoView.hidden = true;
    infoEdit.hidden = false;
    infoEdit.scrollIntoView({ behavior: 'smooth', block: 'center' });
  });

  cancelEditBtn.addEventListener('click', () => {
    infoEdit.hidden = true;
    infoView.hidden = false;
  });

  // For now this just updates the display card in the browser.
  // Hook this up to edit_profile.php (fetch/POST) when the backend is ready.
  editForm.addEventListener('submit', (e) => {
    e.preventDefault();
    //When the button is clicked, give me information about that click inside e-> [event].

    document.getElementById('view-name').textContent = document.getElementById('input-name').value;
    document.getElementById('view-username').textContent = '@' + document.getElementById('input-username').value.replace(/^@/, '');
    document.getElementById('view-email').textContent = document.getElementById('input-email').value;

    infoEdit.hidden = true;
    infoView.hidden = false;
    showToast('Profile updated');
  });

  /* =========================================================
     PROFILE PHOTO — clicking the button opens the file picker,
     picking a file shows an instant local preview
  ========================================================= */
  
  const avatarInput = document.getElementById('avatar-input');
  const avatarPreview = document.getElementById('avatar-preview');

  

  avatarInput.addEventListener('change', () => {
    if (!avatarInput.files || !avatarInput.files[0]) return;

    const reader = new FileReader();
    reader.onload = (e) => { 
      avatarPreview.src = e.target.result;
     };
    reader.readAsDataURL(avatarInput.files[0]);

    // Hook this up to upload_avatar.php (fetch/POST) when the backend is ready.
    showToast('Photo updated (preview only for now)');
  });

  /* =========================================================
     NOTIFICATION TOGGLES
  ========================================================= */
  const saveNotifBtn = document.getElementById('save-notif-btn');
  saveNotifBtn.addEventListener('click', () => {
    // Hook this up to update_notifications.php (fetch/POST) when the backend is ready.
    showToast('Notification preferences saved');
  });

  /* =========================================================
     CHANGE PASSWORD — toggle the hidden form
  ========================================================= */
  const changePasswordBtn = document.getElementById('change-password-btn');
  const passwordForm = document.getElementById('password-form');
  const cancelPasswordBtn = document.getElementById('cancel-password-btn');

  changePasswordBtn.addEventListener('click', () => {
    passwordForm.hidden = !passwordForm.hidden;
    if (!passwordForm.hidden) {
      passwordForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  });

  cancelPasswordBtn.addEventListener('click', () => {
    passwordForm.hidden = true;
    passwordForm.reset();
  });

  passwordForm.addEventListener('submit', (e) => {
    e.preventDefault();

    const newPass = passwordForm.querySelector('[name="new_password"]').value;
    const confirmPass = passwordForm.querySelector('[name="confirm_password"]').value;

    if (newPass !== confirmPass) {
      showToast("New password and confirmation don't match");
      return;
    }

    // Hook this up to change_password.php (fetch/POST) when the backend is ready.
    passwordForm.hidden = true;
    passwordForm.reset();
    showToast('Password updated');
  });

 

  // toggle account dropdown — one listener, toggles both the button and the menu
opnUserInfo.addEventListener("click", (e) => {
  e.preventDefault();
  opnUserInfo.classList.toggle("open");
  AccMenu.classList.toggle("open");
});

});