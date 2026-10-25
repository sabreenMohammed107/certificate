// "Next courses" slider, extracted from des-html/certificate-standalone_3.html.
// Native scroll + snap does the sliding; this script wires the arrows and dots.
(() => {
  const track = document.getElementById('coursesTrack');
  if (!track) return;

  const prev = document.getElementById('coursesPrev');
  const next = document.getElementById('coursesNext');
  const dotsWrap = document.getElementById('coursesDots');
  const cards = [...track.children];
  if (!cards.length) return;

  const step = () => cards[0].offsetWidth + 20; // card width + gap
  const perView = () => Math.max(1, Math.round(track.clientWidth / step()));
  const pages = () => Math.max(1, cards.length - perView() + 1);

  function buildDots() {
    if (!track.clientWidth) return; // hidden view
    dotsWrap.innerHTML = '';
    for (let i = 0; i < pages(); i++) {
      const b = document.createElement('button');
      b.type = 'button';
      b.setAttribute('aria-label', 'Go to course ' + (i + 1));
      b.className = 'h-2 rounded-full transition-all duration-300';
      b.onclick = () => track.scrollTo({ left: i * step() });
      dotsWrap.appendChild(b);
    }
    update();
  }

  function update() {
    const i = Math.round(track.scrollLeft / step());
    const max = track.scrollWidth - track.clientWidth - 2;
    prev.disabled = track.scrollLeft <= 2;
    next.disabled = track.scrollLeft >= max;
    [...dotsWrap.children].forEach((d, k) =>
      d.className = 'h-2 rounded-full transition-all duration-300 ' + (k === i ? 'w-6 bg-crimson' : 'w-2 bg-gray-300'));
  }

  prev.onclick = () => track.scrollBy({ left: -step() });
  next.onclick = () => track.scrollBy({ left: step() });
  track.addEventListener('scroll', () => requestAnimationFrame(update), { passive: true });
  new ResizeObserver(buildDots).observe(track);
  buildDots();
})();
