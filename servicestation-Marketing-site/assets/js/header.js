function toggleClass(el, className, force) {
    if (el) el.classList.toggle(className, force);
}
  
function initScrollHeader() {
    const header = document.querySelector('header');
    window.addEventListener('scroll', () => {
      toggleClass(header, 'scrolled', window.scrollY > 100);
    });
}
  
function initHamburgerMenu() {
    const btn = document.querySelector('.cx_hamburg_btn');
    const menu = document.querySelector('.cx_menu_lists_holder');
    const closeBtn = document.querySelector('.cx_delete_btn');
  
    btn?.addEventListener('click', () => {
      menu?.classList.add('active');
    });
  
    closeBtn?.addEventListener('click', () => {
      menu?.classList.remove('active');
    });
}
  
function updateMenuLeftPosition() {
    const navHolder = document.querySelector('.header_nav_holder');
    const menuList = document.querySelector('.cx_menu_lists_holder');
    const deleteMenuBtn = document.querySelector('.cx_delete_btn');
  
    if (!navHolder || !menuList) return;
  
    const offset = (window.innerWidth - navHolder.offsetWidth) / 2;
    menuList.style.left = `-${offset}px`;
    deleteMenuBtn.style.right = `-${offset - 30}px`;
}
  
function initCapabilitiesDropdown() {
    const navItems = document.querySelectorAll('.nav-item.dropdown');
  
    navItems.forEach(navItem => {
      const toggle = navItem.querySelector('.nav-link.dropdown-toggle');
      const dropdown = navItem.querySelector('.dropdown-menu');
      const noDropdown = navItem.querySelector('.mobile_extra_content_dropdown_menu');
  
      if (!toggle || !dropdown) return;
  
      const container = dropdown.querySelector('.dropdown_all_items_container');
      if (!container) return;
  
      const leftPanel = container.querySelector('.menu_item_panel');
      const middlePanel = container.querySelector('.menu_subitems_panel');
      const rightPanel = container.querySelector('.content_right_panel');
  
      const menuItems = container.querySelectorAll('.menu_item_panel .menu_item');
      const submenus = container.querySelectorAll('.menu_subitems_panel .submenu_group');
      const headingHolder = container.querySelector('.menu_subitems_panel .dynamic_heading_holder');
  
      const rightPanelItems = rightPanel
        ? rightPanel.querySelectorAll('[data-right-id]')
        : [];
  
      function syncRightPanel(menuItem) {
        if (!rightPanel) return;
      
        // Always clear previous active states
        rightPanelItems.forEach(p => p.classList.remove('active'));
      
        if (!menuItem) return;
      
        const rightTarget = menuItem.getAttribute('data-right-target');
      
        // If empty or missing → just clear and exit
        if (!rightTarget) {
            container.classList.add('no_right_panel');
            return;
        }

        container.classList.remove('no_right_panel');
      
        rightPanel
          .querySelector(`[data-right-id="${rightTarget}"]`)
          ?.classList.add('active');
      }      
  
      /* ===== HEIGHT SYNC (CORE FIX) ===== */
      function syncAllPanelHeights() {
        if (!leftPanel || !middlePanel) return;
  
        const viewportHeight = window.innerHeight;
        const availableHeight = viewportHeight - 120; // header offset
  
        const middleH = middlePanel.scrollHeight;
        const rightH = rightPanel ? rightPanel.scrollHeight : 0;
  
        let maxHeight = Math.max(middleH, rightH);
  
        // If viewport not enough → constrain
        if (maxHeight > availableHeight) {
          maxHeight = availableHeight;
        }
  
        leftPanel.style.maxHeight = `${maxHeight}px`;
        middlePanel.style.maxHeight = `${maxHeight}px`;
        if (rightPanel) rightPanel.style.maxHeight = `${maxHeight}px`;
      }
  
      /* ===== OPEN / CLOSE ===== */
      function openDropdown() {
        dropdown.classList.add('show');
        navItem.classList.add('active');
  
        if (!container.querySelector('.menu_item.active') && menuItems.length) {
          const first = menuItems[0];
          first.classList.add('active');
  
          const targetId = first.getAttribute('data-target');
          container.querySelector(`#${targetId}`)?.classList.add('active');
  
          headingHolder.textContent =
            first.getAttribute('data-heading') || '';
  
          syncRightPanel(first);
        }
  
        requestAnimationFrame(syncAllPanelHeights);
      }
  
      function closeDropdown() {
        dropdown.classList.remove('show');
        navItem.classList.remove('active');
  
        menuItems.forEach(i => i.classList.remove('active'));
        submenus.forEach(s => s.classList.remove('active'));
  
        if (noDropdown) {
          noDropdown.classList.remove('show_mobile_menu_items_panel');
          document.querySelector('.cx_delete_btn').style.display = 'inline-flex';
        }
      }
  
      const isMobileView = () => window.innerWidth <= 991;
  
      /* ===== MOBILE ===== */
      if (isMobileView()) {
        let isOpen = false;
  
        toggle.addEventListener('click', e => {
          e.preventDefault();
          isOpen ? closeDropdown() : openDropdown();
          isOpen = !isOpen;
        });
  
        document.addEventListener('click', e => {
          if (!navItem.contains(e.target) && isOpen) {
            closeDropdown();
            isOpen = false;
          }
        });
  
        menuItems.forEach(item => {
          item.addEventListener('click', e => {
            e.preventDefault();
  
            menuItems.forEach(i => i.classList.remove('active'));
            submenus.forEach(s => s.classList.remove('active'));
  
            item.classList.add('active');
  
            const targetId = item.getAttribute('data-target');
            container.querySelector(`#${targetId}`)?.classList.add('active');
  
            headingHolder.textContent =
              item.getAttribute('data-heading') || '';
  
            if (noDropdown) {
              noDropdown.classList.add('show_mobile_menu_items_panel');
              document.querySelector('.cx_delete_btn').style.display = 'none';
            }
  
            syncRightPanel(item);
  
            requestAnimationFrame(syncAllPanelHeights);
          });
        });
  
      /* ===== DESKTOP ===== */
      } else {
        navItem.addEventListener('mouseenter', openDropdown);
        navItem.addEventListener('mouseleave', closeDropdown);
  
        menuItems.forEach(item => {
          item.addEventListener('mouseenter', () => {
            menuItems.forEach(i => i.classList.remove('active'));
            submenus.forEach(s => s.classList.remove('active'));
  
            item.classList.add('active');
  
            const targetId = item.getAttribute('data-target');
            container.querySelector(`#${targetId}`)?.classList.add('active');
  
            headingHolder.textContent =
              item.getAttribute('data-heading') || '';
  
            syncRightPanel(item);
  
            requestAnimationFrame(syncAllPanelHeights);
          });
        });
      }
  
      window.addEventListener('resize', () => {
        requestAnimationFrame(syncAllPanelHeights);
      });
    });
}
  
window.addEventListener('DOMContentLoaded', () => {
    initScrollHeader();
    initHamburgerMenu();
    updateMenuLeftPosition();
    initCapabilitiesDropdown();
});
  
window.addEventListener('resize', updateMenuLeftPosition);
  