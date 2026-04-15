<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Moods – Chaos4Ever</title>
  <link rel="stylesheet" href="{{ asset('css/moods.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>


  <header class="topbar">
    <div class="topbar-left">
      <div class="logo">
        <span class="logo-text">CHAOS4EVER</span>
      </div>
      <span class="tagline">express. connect. be.</span>
    </div>

    <nav class="topnav">
      <a href="{{ url('/perfil') }}" class="nitem">👤 perfil</a>
      <a href="{{ url('/moods') }}" class="nitem active">🎭 moods</a>
      <a href="{{ url('/drama') }}" class="nitem">⚡ drama</a>
      <a href="{{ url('/register') }}" class="nitem">✨ register</a>
    </nav>

    <div class="topbar-right">
      <div class="search-wrap">
        <span>🔍</span>
        <input type="text" id="mood-search" placeholder="como você tá se sentindo?" class="search-input" autocomplete="off">
        <button class="search-clear" id="search-clear" aria-label="limpar busca">✕</button>
      </div>
      <button class="btn-chirp" id="btn-chirp">chirp ✏️</button>
      <div class="user-avatar">
        <img src="{{ asset('images/4.jpeg') }}" alt="avatar">
      </div>
    </div>
  </header>


  <main class="main">

    <div class="page-header">
      <h1 class="page-title">seus moods, suas regras</h1>
      <p class="page-sub">escolha o que mais combina com você hoje.</p>
    </div>


    <div class="no-results" id="no-results">
      <span class="no-results-icon">🔍</span>
      <p>nenhum mood encontrado para "<span id="search-term"></span>"</p>
    </div>

  
    <div class="moods-grid" id="moods-grid">

      <div class="mood-card mood-sad" data-mood="sad" data-keywords="sad triste tristeza pesado choro melancolia">
        <div class="mood-count" id="count-sad">12 pessoas</div>
        <div class="mood-icon">😢</div>
        <h3 class="mood-name">sad</h3>
        <p class="mood-desc">para os dias que pesam.</p>
        <div class="selected-badge">✓ selecionado</div>
      </div>

      <div class="mood-card mood-caotico" data-mood="caótico" data-keywords="caotico caótico bagunça louco energia caos">
        <div class="mood-count" id="count-caotico">8 pessoas</div>
        <div class="mood-icon">⚡</div>
        <h3 class="mood-name">caótico</h3>
        <p class="mood-desc">quando tudo vira bagunça</p>
        <div class="selected-badge">✓ selecionado</div>
      </div>

      <div class="mood-card mood-love" data-mood="love" data-keywords="love amor apaixonado feliz coração carinho">
        <div class="mood-count" id="count-love">21 pessoas</div>
        <div class="mood-icon">💗</div>
        <h3 class="mood-name">love</h3>
        <p class="mood-desc">cheio de amor (ou quase)</p>
        <div class="selected-badge">✓ selecionado</div>
      </div>

      <div class="mood-card mood-overthinker" data-mood="overthinker" data-keywords="overthinker pensando ansioso preocupado pensativo mente">
        <div class="mood-count" id="count-overthinker">17 pessoas</div>
        <div class="mood-icon">🌀</div>
        <h3 class="mood-name">overthinker</h3>
        <p class="mood-desc">pensando demais como sempre.</p>
        <div class="selected-badge">✓ selecionado</div>
      </div>

      <div class="mood-card mood-indie" data-mood="indie" data-keywords="indie música fone sozinho introspectivo calmo">
        <div class="mood-count" id="count-indie">9 pessoas</div>
        <div class="mood-icon">📻</div>
        <h3 class="mood-name">indie</h3>
        <p class="mood-desc">música, fones e ninguém +</p>
        <div class="selected-badge">✓ selecionado</div>
      </div>

      <div class="mood-card mood-nostalgico" data-mood="nostálgico" data-keywords="nostalgico nostálgico saudade memória passado lembrança">
        <div class="mood-count" id="count-nostalgico">6 pessoas</div>
        <div class="mood-icon">🎙️</div>
        <h3 class="mood-name">nostálgico</h3>
        <p class="mood-desc">música, saudade de ninguém.</p>
        <div class="selected-badge">✓ selecionado</div>
      </div>

      <div class="mood-card mood-saudade" data-mood="saudade de 2008" data-keywords="saudade 2008 emo msn orkut nostalgia infancia">
        <div class="mood-count" id="count-saudade">14 pessoas</div>
        <div class="mood-icon">📺</div>
        <h3 class="mood-name">saudade de 2008</h3>
        <p class="mood-desc">saudade de tudo mesmo.</p>
        <div class="selected-badge">✓ selecionado</div>
      </div>

      <div class="mood-card mood-raiva" data-mood="raiva" data-keywords="raiva ódio bravo irritado frustrado fogo">
        <div class="mood-count" id="count-raiva">5 pessoas</div>
        <div class="mood-icon">🔥</div>
        <h3 class="mood-name">raiva</h3>
        <p class="mood-desc">hoje o ódio venceu</p>
        <div class="selected-badge">✓ selecionado</div>
      </div>

      <div class="mood-card mood-vazio" data-mood="vazio" data-keywords="vazio entorpecido sem sentir nada desnorteado perdido">
        <div class="mood-count" id="count-vazio">11 pessoas</div>
        <div class="mood-icon">🫙</div>
        <h3 class="mood-name">vazio</h3>
        <p class="mood-desc">quando nem você se entende</p>
        <div class="selected-badge">✓ selecionado</div>
      </div>

    </div>

      <button class="ver-todos-btn">ver todos</button>
    </div>

  </main>

  <script src="{{ asset('js/moods.js') }}"></script>
</body>
</html>