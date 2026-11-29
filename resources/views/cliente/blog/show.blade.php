
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $post->titulo }} | Valéria Maciel Estética</title>

    <!-- FONTES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Parisienne&family=Playfair+Display+SC:wght@400;600&display=swap" rel="stylesheet">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS DO SITE -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">

    <!-- CSS EXCLUSIVO DESTA PÁGINA -->
    <link rel="stylesheet" href="{{ asset('css/avaliacao.css') }}">
</head>

<body>

    @include('_partials.header')

    <main id="vm-post-pagina">

        <div id="vm-post-container">

            <!-- PRIMEIRA PARTE: POSTAGEM -->
            <article id="vm-post-artigo">

                <!-- IMAGEM -->
                @if($post->imagem)
                    <div id="vm-post-imagem-area">
                        <img
                            id="vm-post-imagem"
                            src="{{ $post->imagem }}"
                            alt="{{ $post->titulo }}"
                        >
                    </div>
                @endif

                <!-- CONTEÚDO DA POSTAGEM -->
                <div id="vm-post-conteudo">

                    <!-- CATEGORIA -->
                    @if($post->categoria)
                        <span id="vm-post-categoria">
                            {{ $post->categoria }}
                        </span>
                    @endif

                    <!-- TÍTULO -->
                    <h1 id="vm-post-titulo">
                        {{ $post->titulo }}
                    </h1>

                    <!-- AUTOR -->
                    <p id="vm-post-autor">
                        Por {{ $post->autor->name }}
                    </p>

                    <!-- TEXTO -->
                    <div id="vm-post-texto">
                        {{ $post->conteudo }}
                    </div>

                    <!-- CURTIDAS -->
                    <section id="vm-post-interacao">

                        @auth

                            @php
                                $curtiu = $post->curtidas()
                                    ->where('user_id', auth()->id())
                                    ->exists();
                            @endphp

                            <form
                                id="vm-post-form-curtir"
                                action="{{ route('cliente.blog.curtir', $post->id) }}"
                                method="POST"
                            >
                                @csrf

                                <button
                                    id="vm-post-botao-curtir"
                                    type="submit"
                                    class="{{ $curtiu ? 'vm-post-curtido' : '' }}"
                                >
                                    {{ $curtiu ? '♥ Curtido' : '♡ Curtir' }}
                                </button>
                            </form>

                        @else

                            <p id="vm-post-login">
                                <a href="{{ route('login') }}">Entre na sua conta</a>
                                para curtir e comentar.
                            </p>

                        @endauth

                    </section>

                </div>

            </article>


            <!-- SEGUNDA PARTE: COMENTÁRIOS -->
            <section id="vm-post-comentarios-area">

                <div id="vm-post-comentarios-conteudo">

                    <!-- FORMULÁRIO DE COMENTÁRIO -->
                    @auth

                        <div id="vm-post-area-comentar">

                            <h2 id="vm-post-titulo-comentar">
                                Deixe seu comentário
                            </h2>

                            <form
                                id="vm-post-form-comentario"
                                action="{{ route('cliente.blog.comentar', $post->id) }}"
                                method="POST"
                            >
                                @csrf

                                <textarea
                                    id="vm-post-campo-comentario"
                                    name="comentario"
                                    rows="4"
                                    placeholder="Escreva seu comentário..."
                                    required
                                ></textarea>

                                <button
                                    id="vm-post-publicar"
                                    type="submit"
                                >
                                    PUBLICAR COMENTÁRIO
                                </button>
                            </form>

                        </div>

                    @else

                        <p id="vm-post-login">
                            <a href="{{ route('login') }}">Entre na sua conta</a>
                            para deixar seu comentário.
                        </p>

                    @endauth


                    <!-- LISTA DE COMENTÁRIOS -->
                    <section id="vm-post-comentarios">

                        <h2 id="vm-post-titulo-comentarios">
                            Comentários
                        </h2>

                        @forelse($post->comentarios as $comentario)

                            <div
                                class="vm-post-comentario"
                                id="vm-post-comentario-{{ $comentario->id }}"
                            >

                                <strong class="vm-post-comentario-autor">
                                    {{ $comentario->usuario->name }}
                                </strong>

                                <p class="vm-post-comentario-texto">
                                    {{ $comentario->comentario }}
                                </p>

                            </div>

                        @empty

                            <p id="vm-post-sem-comentarios">
                                Ainda não há comentários.
                            </p>

                        @endforelse

                    </section>

                </div>

            </section>


            <!-- BOTÃO VOLTAR -->
            <div id="vm-post-area-voltar">

                <a
                    id="vm-post-voltar"
                    href="{{ route('cliente.vitrine.index') }}"
                >
                    ← VOLTAR
                </a>

            </div>

        </div>

    </main>

    @include('_partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
