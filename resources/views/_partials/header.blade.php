
@include('_partials.chatbox')

<nav class="vm-navbar">

    <button
        class="menu-button"
        type="button"
        data-bs-toggle="offcanvas"
        data-bs-target="#menuLateral"
        aria-controls="menuLateral">

        <img src="{{ asset('imagem/menu.png') }}" alt="Menu">
    </button>

    <ul>
        <li><a href="{{ route('home.index') }}">HOME</a></li>
        <li><a href="{{ route('cliente.procedimento.index') }}">PROCEDIMENTOS</a></li>
        <li><a href="{{ route('cliente.agendamentos.index') }}">AGENDAR</a></li>
        <li><a href="{{ route('cliente.vitrine.index') }}">LOJA</a></li>
        <li><a href="{{ route('blog.index') }}">BLOG</a></li>
    </ul>

    <div class="cart-icon">
        @auth
            <a href="{{ route('cliente.perfil.show') }}">
                @if(Auth::user()->cliente && Auth::user()->cliente->foto_perfil)
                    <img
                        src="{{ Auth::user()->cliente->foto_perfil }}"
                        alt="Meu perfil"
                        class="foto-navbar">
                @else
                    @php
                        $nome = trim(Auth::user()->name);
                        $nomes = preg_split('/\s+/', $nome);
                        $iniciais = mb_strtoupper(
                            mb_substr($nomes[0], 0, 1) .
                            (isset($nomes[1]) ? mb_substr($nomes[1], 0, 1) : '')
                        );
                    @endphp

                    <span class="iniciais-navbar">{{ $iniciais }}</span>
                @endif
            </a>
        @else
            <a href="{{ route('login') }}">
                <img
                    src="{{ asset('imagem/perfil-padrao.png') }}"
                    alt="Entrar"
                    class="foto-navbar">
            </a>
        @endauth
    </div>

</nav>

<!-- MENU LATERAL FORA DA NAVBAR -->
<div
    class="offcanvas offcanvas-start menu-lateral"
    tabindex="-1"
    id="menuLateral"
    aria-labelledby="menuLateralLabel">

    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="menuLateralLabel">MENU</h5>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="offcanvas"
            aria-label="Fechar">
        </button>
    </div>

    <div class="offcanvas-body">
        <div class="menu-links">
            <a href="{{ route('home.index') }}">HOME</a>
            <a href="{{ route('cliente.procedimento.index') }}">PROCEDIMENTOS</a>
            <a href="{{ route('cliente.agendamentos.index') }}">AGENDAR</a>
            <a href="{{ route('cliente.vitrine.index') }}">LOJA</a>
            <a href="{{ route('blog.index') }}">BLOG</a>
        </div>
    </div>
</div>

<section class="logo-section">
    <div class="logo">
        <img
            class="logo-icon"
            src="{{ asset('imagem/flor-de-lotus.png') }}"
            alt="Flor">

        Valéria Maciel
        <small>ESTÉTICA</small>
    </div>
</section>
