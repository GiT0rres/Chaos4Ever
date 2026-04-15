  <!DOCTYPE html>
  <html lang="pt-BR">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Drama – Chaos4Ever</title>

    <link rel="stylesheet" href="{{ asset('css/drama.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  </head>

  <body>

  <header class="tb">
    <div class="tb-left">
      <span class="logo">CHAOS4EVER</span>
      <span class="tagline">express. connect. be.</span>
    </div>

    <nav class="topnav">
      <a href="{{ url('/perfil') }}" class="nitem">👤 perfil</a>
      <a href="{{ url('/moods') }}" class="nitem">🎭 moods</a>
      <a href="{{ url('/drama') }}" class="nitem active">⚡ drama</a>
      <a href="{{ url('/register') }}" class="nitem">✨ register</a>
    </nav>

    <div class="tb-right">
      <div class="srch">
        <span style="font-size:11px;opacity:.5">🔍</span>
        <input placeholder="qual babado hoje?">
      </div>

      <button class="btn-chirp btn-open-modal">chirp ✏️</button>

      @auth
      <button class="btn-chirp btn-open-modal">
        <span class="plus">+</span> adicionar drama
      </button>
      @endauth

      <a href="{{ url('/perfil') }}" class="user-avatar">
        <img src="{{ asset('images/4.jpeg') }}" alt="avatar">
      </a>
    </div>
  </header>

  <div class="layout">

  <main class="main">
    <h1 class="ptitle">central do drama 🔥</h1>
    <p class="psub">os babados mais quentes da semana. escolha seu lado.</p>

    <div class="top-actions">
      <div class="filtros">
        <a href="{{ route('drama.index') }}" class="fbtn {{ $filter === 'hot' ? 'active' : '' }}">em alta</a>
        <a href="{{ route('drama.index', ['filter' => 'recent']) }}" class="fbtn {{ $filter === 'recent' ? 'active' : '' }}">recente</a>
        <a href="{{ route('drama.index', ['filter' => 'mine']) }}" class="fbtn {{ $filter === 'mine' ? 'active' : '' }}">meus</a>
      </div>
    </div>

    <div class="posts-lista">
      @forelse ($dramas as $drama)
        <div class="post" data-id="{{ $drama->id }}">
          <div class="post-avatar">
            <img src="{{ $drama->user->avatar_url ?? asset('images/4.jpeg') }}">
          </div>

          <div class="pbody">
            <div class="phead">
              <div class="puinfo">
                <span class="pname">
                    {{ optional($drama->user)->username ?? 'Anônimo' }}
                  </span>    
              </div>

              @if ($drama->badge)
                <span class="drama-badge">{{ $drama->badge }}</span>
              @endif

              @if(true)
                <div>
                  <button class="btn-edit"
                    data-id="{{ $drama->id }}"
                    data-content="{{ $drama->content }}"
                    data-badge="{{ $drama->badge }}">
                    ✏️
                  </button>

                  <form method="POST" action="{{ route('drama.destroy', $drama) }}" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-del-trigger">🗑️</button>
                  </form>
                </div>
              @endcan
            </div>

            <p class="ptext">{{ $drama->content }}</p>

            <div class="pactions">
              <button class="btn-react" data-id="{{ $drama->id }}" data-type="stars">
                ⭐ <span>{{ $drama->stars }}</span>
              </button>

              <span>💬 {{ $drama->comments_count }}</span>

              <button class="btn-react" data-id="{{ $drama->id }}" data-type="fire">
                🔥 <span>{{ $drama->fire }}</span>
              </button>
            </div>
          </div>
        </div>
      @empty
        <p>nenhum drama ainda...</p>
      @endforelse
    </div>

  </main>

  </div>

  
  <div class="modal-overlay" id="modalOverlay">
    <div class="modal">
      <h2 id="modalTitle">novo drama 🔥</h2>

      <form id="dramaForm" method="POST" action="{{ route('drama.store') }}">
        @csrf
        <input type="hidden" name="_method" id="formMethod" value="POST">

        <select name="badge" id="dramaLevel">
          <option value="DRAMA ALERT">DRAMA ALERT</option>
          <option value="NOVO">NOVO</option>
          <option value="POLÊMICA">POLÊMICA</option>
          <option value="URGENTE">URGENTE</option>
        </select>

        <textarea name="content" id="dramaText" maxlength="280"></textarea>
        <div><span id="charCount">0</span>/280</div>

        <button type="button" id="btnCancelModal">cancelar</button>
        <button type="submit">publicar</button>
      </form>
    </div>
  </div>

  
  <div class="del-overlay" id="delOverlay">
    <button id="btnDelCancel">cancelar</button>
    <button id="btnDelConfirm">confirmar</button>
  </div>

  @if(session('toast'))
  <script>
  document.addEventListener('DOMContentLoaded', () => {
    showToast("{{ session('toast') }}");
  });
  </script>
  @endif
<script src="{{ asset('js/drama.js') }}"></script>
  </body>
  </html>