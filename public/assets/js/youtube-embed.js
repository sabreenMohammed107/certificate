// Replaces a YouTube cover link ([data-youtube-embed]) with the real player on click,
// so YouTube is only loaded for visitors who actually press play.
(() => {
  document.querySelectorAll('[data-youtube-embed]').forEach((link) => {
    link.addEventListener('click', (event) => {
      event.preventDefault();

      const iframe = document.createElement('iframe');
      iframe.src = link.dataset.youtubeEmbed;
      iframe.title = 'Interview video';
      iframe.className = 'aspect-video w-full rounded-xl bg-gray-900';
      iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
      iframe.referrerPolicy = 'strict-origin-when-cross-origin';
      iframe.allowFullscreen = true;

      link.replaceWith(iframe);
    });
  });
})();
