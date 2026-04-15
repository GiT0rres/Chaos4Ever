

/* ── Toggle senha ── */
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

const inputMood      = document.getElementById('input-mood')
let activeMood       = inputMood ? inputMood.value || 'indie' : 'indie'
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
    btn.addEventListener('click', () => {
      activeMood = m.label
      if (inputMood) inputMood.value = m.label   // ← atualiza campo hidden
      renderMoods()
    })
    moodsContainer.appendChild(btn)
  })
}
renderMoods()


const defaultAvatars = [
 '/images/1.jpeg',
  '/images/2.jpeg',
  '/images/3.jpeg',
  '/images/4.jpeg'
]

const avRow      = document.getElementById('av-row')
const avAdd      = document.getElementById('av-add')
const fileInput  = document.getElementById('file-input')
const inputAvatar = document.getElementById('input-avatar')
let activeAvatar = inputAvatar ? inputAvatar.value || null : null

function createAvBtn(content, isEmoji = true) {
  const btn = document.createElement('button')
  btn.type = 'button'
  btn.className = 'av-btn' + (activeAvatar === content ? ' active' : '')

  if (isEmoji) {
    btn.textContent = content
  } else {
    const img = document.createElement('img')
    img.src = content
    img.style.cssText = 'width:100%;height:100%;object-fit:cover;border-radius:50%'
    btn.appendChild(img)
  }

  btn.addEventListener('click', () => {
    activeAvatar = content
    if (inputAvatar) inputAvatar.value = content  // ← atualiza campo hidden
    document.querySelectorAll('.av-btn').forEach(b => b.classList.remove('active'))
    btn.classList.add('active')
  })
  return btn
}

function renderDefaultAvatars() {
  if (!avRow) return
  defaultAvatars.forEach(src => {
  avRow.insertBefore(createAvBtn(src, false), avAdd)
})
}

if (avAdd) {
  avAdd.addEventListener('click', () => fileInput && fileInput.click())
}
if (fileInput) {
  fileInput.addEventListener('change', e => {
    const file = e.target.files[0]
    if (!file) return
    const reader = new FileReader()
    reader.onload = ev => {
      const dataUrl = ev.target.result
      const btn = createAvBtn(dataUrl, false)
      avRow.insertBefore(btn, avAdd)
      btn.click()
    }
    reader.readAsDataURL(file)
  })
}


const canvas = document.getElementById('canvas')
if (canvas) {
  const ctx = canvas.getContext('2d')
  let W, H, stars = []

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
    requestAnimationFrame(draw)
  }

  resize()
  window.addEventListener('resize', resize)
  requestAnimationFrame(draw)
}
document.addEventListener('DOMContentLoaded', () => {
  renderDefaultAvatars()
})