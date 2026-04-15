
const toggleBtn = document.getElementById('toggle-pass')
const passInput = document.getElementById('password')
let showPass = false
if (toggleBtn) {
  toggleBtn.addEventListener('click', () => {
    showPass = !showPass
    passInput.type = showPass ? 'text' : 'password'
    toggleBtn.textContent = showPass ? 'x' : 'v'
  })
}

const moods = [
  { label: 'sad',         color: '#6ab0ff' },
  { label: 'caótico',     color: '#ff9a3c' },
  { label: 'love',        color: '#ff5ca8' },
  { label: 'meties',      color: '#38bdf8' },
  { label: 'indie',       color: '#5ce8b0' },
  { label: 'lore',        color: '#a78bfa' },
  { label: 'overthinker', color: '#ff6b6b' },
  { label: 'vazio',       color: '#94a3b8' },
]
let activeMood = 'indie'
const moodsContainer = document.getElementById('moods')

function renderMoods() {
  if (!moodsContainer) return
  moodsContainer.innerHTML = ''
  moods.forEach(m => {
    const btn = document.createElement('button')
    btn.className = 'mood-btn' + (activeMood === m.label ? ' active' : '')
    btn.type = 'button'
    btn.style.setProperty('--c', m.color)
    btn.textContent = '@' + m.label
    btn.addEventListener('click', () => { activeMood = m.label; renderMoods() })
    moodsContainer.appendChild(btn)
  })
}
renderMoods()

const tracks = [
  {
    song:   'The Kill',
    artist: 'Thirty Seconds to Mars',
    cover:  'https://i1.sndcdn.com/artworks-000099761240-dmxpsb-t500x500.jpg',
    duration: 232,
  },
  {
    song:   'Mr. Brightside',
    artist: 'The Killers',
    cover:  'https://i.scdn.co/image/ab67616d0000b273f1c2f0f1c2e2b9a3c5d3e4f5',
    duration: 222,
  },
  {
    song:   'Teenagers',
    artist: 'My Chemical Romance',
    cover:  'https://i.scdn.co/image/ab67616d0000b2737dba70bc8e97e5e4d5e7d9b3',
    duration: 196,
  },
  {
    song:   'In The End',
    artist: 'Linkin Park',
    cover:  'https://i.scdn.co/image/ab67616d0000b273c0d1a0d1c2e2b9a3c5d3e4f5',
    duration: 216,
  },
]


let currentTrack = 0
let isPlaying = false
let progress = 0   // segundos
let ticker = null
let isLiked = false
let isShuffle = false
let isRepeat = false

const elSong    = document.getElementById('player-song')
const elArtist  = document.getElementById('player-artist')
const elCover   = document.getElementById('player-cover')
const elBarFill = document.getElementById('bar-fill')
const elBarTrack= document.getElementById('bar-track')
const elTimeCur = document.getElementById('time-cur')
const elTimeTot = document.getElementById('time-tot')
const elPlay    = document.getElementById('btn-play')
const elPrev    = document.getElementById('btn-prev')
const elNext    = document.getElementById('btn-next')
const elLike    = document.getElementById('player-like')
const elShuffle = document.getElementById('btn-shuffle')
const elRepeat  = document.getElementById('btn-repeat')
const elVol     = document.getElementById('vol-slider')

function fmt(s) {
  const m = Math.floor(s / 60)
  const sec = Math.floor(s % 60)
  return `${m}:${sec.toString().padStart(2, '0')}`
}

function loadTrack(idx) {
  const t = tracks[idx]
  elSong.textContent   = t.song
  elArtist.textContent = t.artist
  elCover.src          = t.cover
  elTimeTot.textContent = fmt(t.duration)
  progress = 0
  updateBar()
}




const volumeSlider = document.getElementById("vol-slider");

volumeSlider.addEventListener("input", () => {
  audio.volume = volumeSlider.value / 100;
});

function updateBar() {
  const t = tracks[currentTrack]
  const pct = (progress / t.duration) * 100
  elBarFill.style.width = pct + '%'
  elTimeCur.textContent = fmt(progress)
}

function play() {
  isPlaying = true
  elPlay.textContent = '⏸'
  ticker = setInterval(() => {
    progress++
    if (progress >= tracks[currentTrack].duration) {
      if (isRepeat) { progress = 0 }
      else { nextTrack() }
    }
    updateBar()
  }, 1000)
}

function pause() {
  isPlaying = false
  elPlay.textContent = '▶'
  clearInterval(ticker)
}

function nextTrack() {
  pause()
  if (isShuffle) {
    currentTrack = Math.floor(Math.random() * tracks.length)
  } else {
    currentTrack = (currentTrack + 1) % tracks.length
  }
  loadTrack(currentTrack)
  play()
}

function prevTrack() {
  pause()
  if (progress > 3) {
    progress = 0; updateBar(); play(); return
  }
  currentTrack = (currentTrack - 1 + tracks.length) % tracks.length
  loadTrack(currentTrack)
  play()
}

elPlay.addEventListener('click', () => { isPlaying ? pause() : play() })
elNext.addEventListener('click', nextTrack)
elPrev.addEventListener('click', prevTrack)

elLike.addEventListener('click', () => {
  isLiked = !isLiked
  elLike.classList.toggle('liked', isLiked)
})

elShuffle.addEventListener('click', () => {
  isShuffle = !isShuffle
  elShuffle.style.color = isShuffle ? '#ff3daa' : ''
})

elRepeat.addEventListener('click', () => {
  isRepeat = !isRepeat
  elRepeat.style.color = isRepeat ? '#ff3daa' : ''
})

elBarTrack.addEventListener('click', e => {
  const rect = elBarTrack.getBoundingClientRect()
  const pct  = (e.clientX - rect.left) / rect.width
  progress   = Math.floor(pct * tracks[currentTrack].duration)
  updateBar()
})

loadTrack(0)

const vizContainer = document.getElementById('viz-bars')
if (vizContainer) {
  const barCount = 28
  for (let i = 0; i < barCount; i++) {
    const bar = document.createElement('div')
    bar.className = 'viz-bar'
    const h = Math.random() * 22 + 4
    bar.style.setProperty('--h', h + 'px')
    bar.style.setProperty('--d', (Math.random() * 0.5 + 0.4) + 's')
    bar.style.animationDelay = (Math.random() * 0.4) + 's'
    bar.style.flex = '1'
    vizContainer.appendChild(bar)
  }
}

const canvas = document.getElementById('canvas')
const ctx    = canvas.getContext('2d')
let W, H, stars = [], raf = null

function resize() {
  W = canvas.width  = window.innerWidth
  H = canvas.height = window.innerHeight
  stars = Array.from({ length: 300 }, () => ({
    x: Math.random() * W,
    y: Math.random() * H,
    baseR:    Math.random() * 1.4 + 0.3,
    pulseAmp: Math.random() * 0.9 + 0.1,
    phase:    Math.random() * Math.PI * 2,
    speed:    Math.random() * 0.8 + 0.3,
    color: Math.random() > 0.88
      ? (Math.random() > 0.5 ? '#ff3daa' : '#c97bff')
      : 'white',
  }))
}

function draw(t) {
  ctx.clearRect(0, 0, W, H)
  const ts = t * 0.001
  for (const s of stars) {
    const pulse = Math.abs(Math.sin(s.phase + ts * s.speed))
    const r = s.baseR + s.pulseAmp * pulse
    ctx.globalAlpha = 0.12 + 0.88 * pulse
    ctx.fillStyle   = s.color
    ctx.beginPath()
    ctx.arc(s.x, s.y, r, 0, Math.PI * 2)
    ctx.fill()
  }
  ctx.globalAlpha = 1
  raf = requestAnimationFrame(draw)
}

resize()
window.addEventListener('resize', resize)
raf = requestAnimationFrame(draw)