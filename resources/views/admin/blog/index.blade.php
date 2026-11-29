
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Blog | Valéria Maciel Estética</title>

    <!-- FONTES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Parisienne&family=Playfair+Display+SC:wght@400;700&display=swap"
        rel="stylesheet"
    >

    <!-- BOOTSTRAP -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- BOOTSTRAP ICONS -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    >

    <!-- CSS ADMINISTRATIVO -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <!-- CSS EXCLUSIVO DO BLOG -->
    <link rel="stylesheet" href="{{ asset('css/blog-lista-admin.css') }}">
</head>

<body>

    @include('admin._partials_admin.header_admin')

    <main class="blog-lista-admin">

        <div class="blog-lista-container">

            <!-- CABEÇALHO -->
            <header class="blog-lista-cabecalho">

            

                <div class="blog-lista-topo">

                    <div>
                        <h1>BLOG</h1>

                      <span class="blog-lista-identificacao">
                    ÁREA ADMINISTRATIVA · CONTEÚDOS
                </span>
                    </div>

                    <a
                        href="{{ route('admin.blog.create') }}"
                        class="blog-lista-nova-publicacao"
                    >
                        + NOVA PUBLICAÇÃO
                    </a>

                </div>

                <div class="blog-lista-linha"></div>

            </header>

            <!-- MENSAGEM DE SUCESSO -->
            @if(session('sucesso'))

                <div class="blog-lista-sucesso">
                    {{ session('sucesso') }}
                </div>

            @endif

            <!-- PUBLICAÇÕES -->
            <div class="blog-lista-grid">

                @forelse($posts as $post)

                    <article class="blog-lista-card">

                        <!-- IMAGEM -->
                        @if($post->imagem)

                            <div class="blog-lista-imagem">
                                <img
                                    src="{{ asset('storage/' . $post->imagem) }}"
                                    alt="{{ $post->titulo }}"
                                >
                            </div>

                        @endif

                        <!-- CONTEÚDO -->
                        <div class="blog-lista-conteudo">

                            <span class="blog-lista-categoria">
                                {{ $post->categoria ?? 'Sem categoria' }}
                            </span>

                            <h2>
                                {{ $post->titulo }}
                            </h2>

                            <p class="blog-lista-descricao">
                                {{ Str::limit($post->conteudo, 180) }}
                            </p>

                            <!-- INTERAÇÕES -->
                            <div class="blog-lista-interacoes">

                                <span>
                                    <i class="bi bi-heart"></i>
                                    {{ $post->curtidas_count }}
                                    CURTIDAS
                                </span>

                                <span>
                                    <i class="bi bi-chat-left-text"></i>
                                    {{ $post->comentarios_count }}
                                    COMENTÁRIOS
                                </span>

                            </div>

                            <!-- AÇÕES -->
                            <div class="blog-lista-acoes">

                                <a
                                    href="{{ route('admin.blog.show', $post->id) }}"
                                    class="blog-lista-ver"
                                >
                                    <i class="bi bi-eye"></i>
                                    VER
                                </a>

                                <a
                                    href="{{ route('admin.blog.edit', $post->id) }}"
                                    class="blog-lista-editar"
                                >
                                    <i class="bi bi-pencil"></i>
                                    EDITAR
                                </a>

                                <form
                                    action="{{ route('admin.blog.destroy', $post->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Deseja realmente excluir esta publicação?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="blog-lista-excluir"
                                    >
                                        <i class="bi bi-trash3"></i>
                                        EXCLUIR
                                    </button>

                                </form>

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="blog-lista-vazio">

                        <i class="bi bi-journal-text"></i>

                        <h2>NENHUMA PUBLICAÇÃO AINDA</h2>

                        <p>
                            Comece criando sua primeira publicação para o blog.
                        </p>

                        <a href="{{ route('admin.blog.create') }}">
                            CRIAR PUBLICAÇÃO
                        </a>

                    </div>

                @endforelse

            </div>

            <!-- PAGINAÇÃO -->
            @if($posts->hasPages())

                <div class="blog-lista-paginacao">
                    {{ $posts->links() }}
                </div>

            @endif

        </div>

    </main>

    @include('admin._partials_admin.footer_admin')

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
