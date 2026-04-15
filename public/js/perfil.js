
document.addEventListener('DOMContentLoaded', () => {

  
  const playBtn = document.getElementById('playBtn');
  let isPlaying = false;

  if (playBtn) {
    playBtn.addEventListener('click', () => {
      isPlaying = !isPlaying;
      playBtn.textContent = isPlaying ? '⏸' : '▶';

    
      const bars = document.querySelectorAll('.np-waveform span');
      bars.forEach(bar => {
        bar.style.animationPlayState = isPlaying ? 'running' : 'paused';
      });
    });
  }

  const tabs = document.querySelectorAll('.mood-tab');
  const moodContent = document.getElementById('moodContent');

  const moodData = {
    promosa: {
      word: 'bittersweet',
      desc: 'smiling on the outside<br>screaming on the inside.'
    },
    salvos: {
      word: 'melancholy',
      desc: 'happy and sad at the same time,<br>missing something you can\'t name.'
    }
  };

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      const key = tab.dataset.tab;
      const data = moodData[key];
      if (data && moodContent) {
        moodContent.innerHTML = `
          <div class="mood-card" style="animation: fadeIn 0.25s ease">
            <p class="mood-word">${data.word}</p>
            <p class="mood-desc">${data.desc}</p>
          </div>
        `;
      }
    });
  });

  const navItems = document.querySelectorAll('.nav-item');
  navItems.forEach(item => {
    item.addEventListener('click', e => {
      e.preventDefault();
      navItems.forEach(n => n.classList.remove('active'));
      item.classList.add('active');
    });
  });

  const sideItems = document.querySelectorAll('.side-item');
  sideItems.forEach(item => {
    item.addEventListener('click', e => {
      e.preventDefault();
      sideItems.forEach(s => s.classList.remove('active'));
      item.classList.add('active');
    });
  });

  const times = document.querySelector('.np-times');
  let seconds = 82; // 1:22
  const total = 262; // 4:22

  function formatTime(s) {
    const m = Math.floor(s / 60);
    const sec = s % 60;
    return `${m}:${sec.toString().padStart(2, '0')}`;
  }

  setInterval(() => {
    if (!isPlaying) return;
    seconds = (seconds + 1) % total;
    if (times) {
      const spans = times.querySelectorAll('span');
      if (spans[0]) spans[0].textContent = formatTime(seconds);
    }
  }, 1000);

  const amigos = document.querySelectorAll('.amigo');
  amigos.forEach(amigo => {
    amigo.addEventListener('mouseenter', () => {
      const name = amigo.querySelector('.amigo-name');
      if (name) name.style.color = '#ff5ca8';
    });
    amigo.addEventListener('mouseleave', () => {
      const name = amigo.querySelector('.amigo-name');
      if (name) name.style.color = '';
    });
  });

  const chirpBtn = document.querySelector('.btn-chirp');
  if (chirpBtn) {
    chirpBtn.addEventListener('click', () => {
      chirpBtn.textContent = '✦ chirped!';
      chirpBtn.style.background = '#8a2be2';
      setTimeout(() => {
        chirpBtn.textContent = 'chirp ✏️';
        chirpBtn.style.background = '';
      }, 1500);
    });
  }

  const style = document.createElement('style');
  style.textContent = `
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(6px); }
      to   { opacity: 1; transform: translateY(0); }
    }
  `;
  document.head.appendChild(style);

  document.addEventListener('keydown', e => {
    if (e.code === 'Space' && e.target.tagName !== 'INPUT') {
      e.preventDefault();
      if (playBtn) playBtn.click();
    }
  });

});