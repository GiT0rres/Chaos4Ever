<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>CHAOS4EVER</title>
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet" />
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
      <img class="chain-img" src="{{ asset('images/corrente.png') }}" alt="corrente" />
      <div class="postit-wrap">
        <img class="postit-bg" src="{{ asset('images/postit.png') }}" alt="post-it" onerror="this.style.display='none'" />
        <div class="postit-text"></div>
      </div>
      <div class="bear-wrap">
        <img class="bear-img" src="{{ asset('images/pelucia.png') }}" alt="ursinho" onerror="this.style.display='none'" />
      </div>
    </div>
  </aside>

  
  <main class="center">
    <h1 class="logo">CHAOS4EVER</h1>

    <div class="form-card">
      <p class="tagline">crie sua conta, compartilhe seus moods.</p>

      <form method="POST" action="{{ url('/register') }}" id="register-form" enctype="multipart/form-data">
        @csrf
        {{-- Username --}}
        <div class="field">
          <input
            id="username"
            name="username"
            type="text"
            placeholder="username"
            autocomplete="off"
            value="{{ old('username') }}"
          />
          @error('username')
            <span class="field-error">{{ $message }}</span>
          @enderror
        </div>

        {{-- E-mail --}}
        <div class="field">
          <input
            id="email"
            name="email"
            type="email"
            placeholder="email"
            autocomplete="off"
            value="{{ old('email') }}"
          />
          @error('email')
            <span class="field-error">{{ $message }}</span>
          @enderror
        </div>

        {{-- Senha --}}
        <div class="field field--pass">
          <input id="password" name="password" type="password" placeholder="senha" />
          <button class="eye" id="toggle-pass" type="button" tabindex="-1">v</button>
          @error('password')
            <span class="field-error">{{ $message }}</span>
          @enderror
        </div>

        {{-- Confirmação de senha --}}
        <div class="field field--pass">
          <input id="password_confirmation" name="password_confirmation" type="password" placeholder="confirmar senha" />
        </div>

        {{-- Data de nascimento --}}
        <div class="field">
          <input
            id="birthdate"
            name="birthdate"
            type="date"
            value="{{ old('birthdate') }}"
          />
          @error('birthdate')
            <span class="field-error">{{ $message }}</span>
          @enderror
        </div>

      
        <input type="hidden" name="avatar" id="input-avatar" value="{{ old('avatar') }}" />
        <input type="hidden" name="mood"   id="input-mood"   value="{{ old('mood', 'indie') }}" />

        <button class="btn-criar" type="submit">criar conta</button>
      </form>
    </div>

   
    <p class="login-txt">já tem conta? <a href="{{ route('login') }}">entrar</a></p>
  </main>

  <aside class="right">
    <span class="arrow-deco">↙</span>
    <div class="cards-wrap">

      <div class="card avatar-card">
        <p class="card-title">escolha seu avatar</p>
        <div class="av-row" id="av-row">
          <button class="av-add" id="av-add" title="Adicionar avatar">+</button>
          <input id="file-input" type="file" accept="image/*" style="display:none" />
        </div>
      </div>

      <div class="mood-card">
        <p class="card-title">escolha seu mood inicial</p>
        <div class="moods" id="moods"></div>
      </div>

    </div>
  </aside>

</div>
</div>
<script src="{{ asset('js/register.js') }}"></script>
</body>
</html>