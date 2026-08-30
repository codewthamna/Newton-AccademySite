document.addEventListener('DOMContentLoaded', () => {

  /* =========================================================
     SIDEBAR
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
     MINI CALENDAR
  ========================================================= */
  const calMonthEl = document.getElementById('cal-month');
  const calGridEl = document.getElementById('cal-grid');
  const prevBtn = document.getElementById('cal-prev');
  const nextBtn = document.getElementById('cal-next');

  const today = new Date();
  let viewDate = new Date(today.getFullYear(), today.getMonth(), 1);

  // demo deadline days for the current real month, purely illustrative
  const eventDays = [5, 12, 21];

  const monthNames = ['January','February','March','April','May','June',
    'July','August','September','October','November','December'];

  function renderCalendar(date) {
    const year = date.getFullYear();
    const month = date.getMonth();

    calMonthEl.textContent = `${monthNames[month]} ${year}`;
    calGridEl.innerHTML = '';

    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const daysInPrevMonth = new Date(year, month, 0).getDate();

    const isCurrentMonth = year === today.getFullYear() && month === today.getMonth();

    // leading days from previous month
    for (let i = firstDay - 1; i >= 0; i--) {
      const d = document.createElement('span');
      d.className = 'day muted';
      d.textContent = daysInPrevMonth - i;
      calGridEl.appendChild(d);
    }

    // days of current month
    for (let d = 1; d <= daysInMonth; d++) {
      const el = document.createElement('span');
      el.className = 'day';
      el.textContent = d;

      if (isCurrentMonth && d === today.getDate()) {
        el.classList.add('today');
      }
      if (isCurrentMonth && eventDays.includes(d)) {
        el.classList.add('event');
      }
      calGridEl.appendChild(el);
    }

    // trailing days to complete the grid (up to 42 cells)
    const totalCells = firstDay + daysInMonth;
    const trailing = (7 - (totalCells % 7)) % 7;
    for (let d = 1; d <= trailing; d++) {
      const el = document.createElement('span');
      el.className = 'day muted';
      el.textContent = d;
      calGridEl.appendChild(el);
    }
  }

  prevBtn.addEventListener('click', () => {
    viewDate.setMonth(viewDate.getMonth() - 1);
    renderCalendar(viewDate);
  });

  nextBtn.addEventListener('click', () => {
    viewDate.setMonth(viewDate.getMonth() + 1);
    renderCalendar(viewDate);
  });

  renderCalendar(viewDate);

  /* =========================================================
     FILTERING
  ========================================================= */
  const filterBtns = document.querySelectorAll('.filter-btn');
  const courseCards = document.querySelectorAll('#course-list .card');
  const emptyState = document.getElementById('empty-state');
  const courseList = document.getElementById('course-list');

  function applyFilter(filter) {
    let visibleCount = 0;

    courseCards.forEach(card => {
      const matches = filter === 'all' || card.dataset.status === filter;
      card.style.display = matches ? '' : 'none';
      if (matches) visibleCount++;
    });

    const noCourses = visibleCount === 0;
    emptyState.hidden = !noCourses;
    courseList.style.display = noCourses ? 'none' : 'grid';
  }

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      applyFilter(btn.dataset.filter);
    });
  });

  /* =========================================================
     EMPTY STATE — browse courses button
  ========================================================= */
  const browseBtn = document.getElementById('browse-btn');
  if (browseBtn) {
    browseBtn.addEventListener('click', () => {
      // Reset to "All" so the learner sees every enrolled course again
      filterBtns.forEach(b => b.classList.remove('active'));
      document.querySelector('.filter-btn[data-filter="all"]').classList.add('active');
      applyFilter('all');
    });
  }


  // toggle account dropdown — one listener, toggles both the button and the menu
opnUserInfo.addEventListener("click", (e) => {
  e.preventDefault();
  opnUserInfo.classList.toggle("open");
  AccMenu.classList.toggle("open");
});

});