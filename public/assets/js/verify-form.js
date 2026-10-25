// Search page form behaviour, from senior-academy-single.html:
// focus the input instead of submitting when empty, and show "Checking…" while the lookup loads.
(() => {
  const form = document.getElementById('verifyForm');
  if (!form) return;

  const input = document.getElementById('certId');
  const button = document.getElementById('verifyBtn');

  form.addEventListener('submit', (event) => {
    input.value = input.value.trim().toUpperCase();
    if (!input.value) {
      event.preventDefault();
      input.focus();
      return;
    }
    button.disabled = true;
    button.textContent = 'Checking…';
  });

  // Re-enable the button when the page is restored from the back/forward cache.
  window.addEventListener('pageshow', () => {
    button.disabled = false;
    button.textContent = 'Search & Verify';
  });
})();
