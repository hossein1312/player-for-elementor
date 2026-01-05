document.addEventListener('DOMContentLoaded', () => {
  const formatTime = s => isNaN(s) ? '0:00' : `${Math.floor(s/60)}:${(Math.floor(s%60)<10?'0':'')+Math.floor(s%60)}`;

  document.querySelectorAll('[data-target]').forEach(btn => {
    const targetId = btn.dataset.target;
    const media = document.getElementById(targetId);
    if (!media) return;

    const isVideo = media.tagName === 'VIDEO';
    const playBtn = btn.closest('.hm-player-controls').querySelector('[data-action="playpause"]');
    const stopBtn = btn.closest('.hm-player-controls').querySelector('[data-action="stop"]');
    const progress = document.getElementById(targetId + '-progress');
    const currentTimeEl = btn.closest('.hm-player-controls').querySelector(`[data-current="${targetId}"]`);
    const durationEl = btn.closest('.hm-player-controls').querySelector(`[data-duration="${targetId}"]`);
    const volumeInput = btn.closest('.hm-player-controls').querySelector(`[data-volume="${targetId}"]`);
    const volumeLevel = document.getElementById(targetId + '-volumelevel');
    const seekBar = btn.closest('.hm-player-controls').querySelector(`[data-seek="${targetId}"]`);

    const playSVG = '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>';
    const pauseSVG = '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/></svg>';

    // Events
    btn.addEventListener('click', () => {
      if (btn.dataset.action === 'playpause') {
        media.paused ? media.play().then(() => playBtn.innerHTML = pauseSVG) : media.pause() && (playBtn.innerHTML = playSVG);
      } else if (btn.dataset.action === 'stop') {
        media.pause(); media.currentTime = 0; playBtn.innerHTML = playSVG;
      } else if (btn.dataset.action === 'fullscreen' && isVideo) {
        media.requestFullscreen?.() || media.webkitRequestFullscreen?.();
      }
    });

    media.addEventListener('timeupdate', () => {
      const percent = (media.currentTime / media.duration) * 100;
      progress.style.width = percent + '%';
      currentTimeEl.textContent = formatTime(media.currentTime);
    });

    media.addEventListener('loadedmetadata', () => {
      durationEl.textContent = formatTime(media.duration);
    });

    seekBar.addEventListener('click', e => {
      const rect = seekBar.getBoundingClientRect();
      const percent = (e.clientX - rect.left) / rect.width;
      media.currentTime = percent * media.duration;
    });

    volumeInput && volumeInput.addEventListener('input', () => {
      media.volume = volumeInput.value / 100;
      volumeLevel.style.width = volumeInput.value + '%';
    });
  });
});