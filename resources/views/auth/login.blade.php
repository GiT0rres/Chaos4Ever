<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>CHAOS4EVER</title>
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet" />
</head>
<body>
<div class="wrapper">
<canvas id="canvas" class="stars"></canvas>
<div class="nebula n1"></div>
<div class="nebula n2"></div>
<div class="page">

  
  <aside class="left">
    <div class="left-inner">
      <span class="note">♪</span>
      <div class="postit-wrap">
        <img class="postit-bg" src="{{ asset('images/postit.png') }}" alt="post-it" onerror="this.style.display='none'" />
        <div class="postit-text"></div>
      </div>
    </div>
  </aside>

  
  <main class="center">
    <h1 class="logo">CHAOS4EVER</h1>

    {{-- Mensagem de sucesso (ex: vindo do cadastro) --}}
    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="form-card">
      <p class="tagline">entre na sua conta.</p>

      <form method="POST" action="{{ url('/login') }}" id="login-form">
        @csrf

        <div class="field">
          <input
            id="username"
            name="username"
            type="text"
            placeholder="username ou email"
            autocomplete="off"
            value="{{ old('username') }}"
          />
          @error('username')
            <span class="field-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="field field--pass">
          <input id="password" name="password" type="password" placeholder="senha" />
          <button class="eye" id="toggle-pass" type="button" tabindex="-1">v</button>
          @error('password')
            <span class="field-error">{{ $message }}</span>
          @enderror
        </div>

        <button class="btn-criar" type="submit">entrar</button>
      </form>

      

    <p class="login-txt">não tem conta? <a href="{{ route('register') }}">criar agora ✦</a></p>
  </main>

  
  <aside class="right">
    <span class="arrow-deco">↙</span>
    <div class="cards-wrap">

    
      <div class="player-card">
        <div class="player-cover-wrap">
          <img class="player-cover" id="player-cover"
            src="https://i1.sndcdn.com/artworks-000099761240-dmxpsb-t500x500.jpg"
            alt="album cover" />
            <audio id="audio-player" src=public/musica/30 second to mars - the kill.mp3></audio>
            <audio src="/musica/30 second to mars - the kill.mp3"></audio>
          <div class="player-text">
            <div class="player-song" id="player-song">QUEEN</div>
            <div class="player-artist" id="player-artist">BOHIEMAN RhAPSODY</div>
          </div>
          <button class="player-like" id="player-like" title="curtir">♥</button>
        </div>
        <div class="player-progress-wrap">
          <div class="player-bar-track" id="bar-track">
            <div class="player-bar-fill" id="bar-fill"></div>
          </div>
          <div class="player-times">
            <span id="time-cur">0:00</span>
            <span id="time-tot">3:52</span>
          </div>
        </div>
        <div class="player-controls">
          <button class="ctrl-btn" id="btn-shuffle" title="aleatório">⇄</button>
          <button class="ctrl-btn" id="btn-prev" title="anterior">⏮</button>
          <button class="ctrl-btn play" id="btn-play" title="play/pause">▶</button>
          <button class="ctrl-btn" id="btn-next" title="próximo">⏭</button>
          <button class="ctrl-btn" id="btn-repeat" title="repetir">↻</button>
        </div>
        <div class="player-volume">
          <span class="vol-icon">🔈</span>
          <input class="vol-slider" id="vol-slider" type="range" min="0" max="100" value="70" />
        </div>
      </div>

    </div>
  </aside>

</div>
</div>
<script src="{{ asset('js/login.js') }}" defer></script>
</body>
</html>