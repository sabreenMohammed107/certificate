// Admin panel behaviour: delete confirmations and the mobile sidebar toggle.
(() => {
  document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;
    if (message && !window.confirm(message)) event.preventDefault();
  });

  const sidebar = document.getElementById('adminSidebar');
  const backdrop = document.getElementById('adminSidebarBackdrop');
  const setOpen = (open) => {
    sidebar?.classList.toggle('-translate-x-full', !open);
    backdrop?.classList.toggle('hidden', !open);
  };

  document.querySelectorAll('[data-sidebar-toggle]').forEach((button) =>
    button.addEventListener('click', () => setOpen(sidebar?.classList.contains('-translate-x-full'))));
  backdrop?.addEventListener('click', () => setOpen(false));
})();
