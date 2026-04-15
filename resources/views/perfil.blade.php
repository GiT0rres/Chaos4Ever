<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chaos4Ever</title>
  <link rel="stylesheet" href="{{ asset('css/perfil.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

  <header class="topbar">
    <div class="topbar-left">
      <div class="logo">
        <span class="logo-text">CHAOS4EVER</span>
        <span class="logo-star"></span>
      </div>
      <span class="tagline">express. connect. be.</span>
    </div>

     <nav class="topnav">
     <a href="{{ url('/perfil') }}" class="nitem active">👤 perfil</a>
      <a href="{{ url('/moods') }}" class="nitem">🎭 moods</a>
      <a href="{{ url('/drama') }}" class="nitem">⚡ drama</a>
      <a href="{{ url('/register') }}" class="nitem">✨ register</a>
      <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit" class="nitem">Sair</button>
</form>
    </nav>

    <div class="topbar-right">
      <div class="search-wrap">
        <span class="search-icon">🔍</span>
        <input type="text" placeholder="buscar moods, pessoas..." class="search-input">
      </div>
      <button class="btn-chirp">chirp ✏️</button>
    </div>
  </header>

  <div class="layout">

  
    <main class="profile-area">

       
      <span class="area-star as1">✦</span>
      <span class="area-star as2">✸</span>
      <span class="area-star as3">✦</span>
      <span class="area-star as4">✦</span>

   
      <div class="profile-card">

        
        <span class="deco deco-star1">✦</span>
        <span class="deco deco-star2">✦</span>
        <span class="deco deco-star3">✸</span>
        <span class="deco deco-heart">💜</span>
        <span class="deco deco-px">✦</span>

        
        <div class="avatar-wrap">
            <div class="avatar-img">
             {{-- Avatar --}}
<div class="avatar-wrap">
    <div class="avatar-ring">
        <div class="avatar-img">
            <img 
                src="{{ asset('images/1.jpeg') }}" 
                alt="Avatar" 
                width="110" 
                height="110" 
                style="border-radius: 50%; object-fit: cover;"
            />
        </div>
</div>
                <circle cx="55" cy="55" r="55" fill="#1a0030"/>
                <circle cx="55" cy="42" r="22" fill="#f4b090"/>
                <ellipse cx="55" cy="42" rx="22" ry="14" fill="#1a0015" opacity="0.5"/>
                <ellipse cx="45" cy="40" rx="3" ry="3.5" fill="#fff"/>
                <ellipse cx="65" cy="40" rx="3" ry="3.5" fill="#fff"/>
                <circle cx="46" cy="41" r="2" fill="#111"/>
                <circle cx="66" cy="41" r="2" fill="#111"/>
                <path d="M49 48 Q55 53 61 48" stroke="#c08070" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                <ellipse cx="55" cy="80" rx="30" ry="22" fill="#2a0045"/>
                <!-- hair pin deco -->
                <circle cx="42" cy="28" r="4" fill="#ff5ca8"/>
                <path d="M39 28 Q42 22 45 28" stroke="#ff5ca8" stroke-width="2" fill="none"/>
                <!-- phone in hand suggestion -->
                <rect x="60" y="55" width="18" height="28" rx="3" fill="#ff88cc" opacity="0.6"/>
                <rect x="62" y="57" width="14" height="24" rx="2" fill="#220030" opacity="0.7"/>
              </svg>
            </div>
          </div>
         
          <div class="pixel-heart">
            <svg viewBox="0 0 40 36" width="40" height="36">
              <path d="M20 34 L4 18 C0 14 0 8 4 5 C8 2 13 3 16 6 L20 10 L24 6 C27 3 32 2 36 5 C40 8 40 14 36 18 Z" fill="#ff3399" opacity="0.9"/>
              <path d="M20 28 L7 16 C5 14 5 11 7 9 C9 7 12 8 14 10 L20 16 L26 10 C28 8 31 7 33 9 C35 11 35 14 33 16 Z" fill="#ff88cc" opacity="0.6"/>
            </svg>
          </div>
        </div>

       
        <div class="profile-name-inline">
          <span class="pname">{{ Auth::user()->username }} ✦</span>
          <span class="phandle">@moonlit_mess</span>
        </div>

      
        <div class="profile-info">
         <span class="pname">{{ Auth::user()->username }} ✦</span>
          <p class="profile-bio">
            poeta de plantão, amante de memes e vibes noturnas. <br>
            aqui pra compartilhar meus pensamentos caóticos e me conectar com almas afins.
          </p>

        

          <div class="mood-tag">
            <span class="mood-dot"></span>
            mood: <strong>overthinker</strong>
          </div>

          <div class="profile-stats">
            <div class="stat">
              <span class="stat-num">312</span>
              <span class="stat-lbl">chirps</span>
            </div>
            <div class="stat">
              <span class="stat-num">1.8K</span>
              <span class="stat-lbl">seguidores</span>
            </div>
            <div class="stat">
              <span class="stat-num">524</span>
              <span class="stat-lbl">seguindo</span>
            </div>
          </div>
        </div>

    
      </div>

    </main>

   
    <aside class="right-panel">

    
      <div class="now-playing">
        <div class="np-badge">ouvindo</div>
        <div class="np-content">
         <div class="np-cover">
  <img src="{{ asset('images/decode.jpeg') }}" alt="capa">
</div>
          <div class="np-info">
            <p class="np-title">Decode</p>
            <p class="np-artist">Paramore</p>
            <div class="np-waveform">
              <span></span><span></span><span></span><span></span><span></span>
              <span></span><span></span><span></span><span></span><span></span>
              <span></span><span></span><span></span><span></span><span></span>
              <span></span><span></span><span></span><span></span><span></span>
            </div>
            <div class="np-times">
              <span>1:22</span>
              <span>4:22</span>
            </div>
          </div>
          <button class="np-play" id="playBtn">▶</button>
        </div>
        <div class="np-controls">
          <button class="ctrl-btn">⏮</button>
          <button class="ctrl-btn ctrl-circle">⏸</button>
          <button class="ctrl-btn">🔖</button>
        </div>
      </div>

    
      <div class="mood-tabs">
        <button class="mood-tab active" data-tab="promosa">mood do promosa</button>
        <button class="mood-tab" data-tab="salvos">salvos</button>
        <span class="mood-heart">🤍</span>
      </div>

     
      <div class="mood-content" id="moodContent">
  <div class="mood-card">
    <p class="mood-word">bittersweet</p>
    <p class="mood-desc">smiling on the outside<br>screaming on the inside.</p>
  </div>
</div>

  <div class="amigos-section">
  <p class="amigos-title">
    amigos <span class="amigos-count">online</span>
  </p>

  <div class="amigo-list">

   
    <div class="amigo">
  <div class="amigo-av">
    <img src="{{ asset('images/1.jpeg') }}" alt="amigo 1">
  </div>
  <span class="amigo-name">@lvyy</span>
</div>

<div class="amigo">
  <div class="amigo-av">
    <img src="{{ asset('images/2.jpeg') }}" alt="amigo 2">
  </div>
  <span class="amigo-name">@pixeldream ✦</span>
</div>

<div class="amigo">
  <div class="amigo-av">
    <img src="{{ asset('images/3.jpeg') }}" alt="amigo 3">
  </div>
  <span class="amigo-name">@pimocore ✦</span>
</div>
  </div>
</div>

    </aside>
  </div>

  <script src="{{ asset('js/perfil.js') }}"></script>
</body>
</html>