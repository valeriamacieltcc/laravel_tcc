
<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Postagem | Valéria Maciel Estética</title>

    <!-- FONTES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Parisienne&family=Playfair+Display+SC:wght@400;700&display=swap" rel="stylesheet">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS ADMINISTRATIVO -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

</head>

<body>

    <!-- HEADER ADMIN -->
    @include('admin._partials_admin.header_admin')


    <main class="blog-post-admin">

        <div class="blog-post-admin-container">

           


            <!-- POSTAGEM -->
            <article class="blog-post-admin-card">

                <!-- IMAGEM -->
               @if($post->imagem)

    @php
        $imagemPost = $post->imagem;

        if (\Illuminate\Support\Str::startsWith($imagemPost, ['http://', 'https://'])) {
            $caminhoPost = $imagemPost;
        } elseif (\Illuminate\Support\Str::startsWith($imagemPost, 'imagem/')) {
            $caminhoPost = asset($imagemPost);
        } else {
            $caminhoPost = asset('storage/' . $imagemPost);
        }
    @endphp

    <div class="blog-post-admin-imagem">

        <img
            src="{{ $caminhoPost }}"
            alt="{{ $post->titulo }}"
        >

    </div>

@endif


                <!-- CONTEÚDO -->
                <div class="blog-post-admin-conteudo">

                    <!-- CATEGORIA -->
                    <span class="blog-post-admin-categoria">
                        {{ $post->categoria ?? 'Sem categoria' }}
                    </span>


                    <!-- TÍTULO -->
                    <h1 class="blog-post-admin-titulo">
                        {{ $post->titulo }}
                    </h1>


                    <!-- AUTOR -->
                    <p class="blog-post-admin-autor">
                        Publicado por {{ $post->autor->name }}
                    </p>


                    <div class="blog-post-admin-divisor"></div>


                    <!-- TEXTO -->
                    <div class="blog-post-admin-texto">
                        {{ $post->conteudo }}
                    </div>


                    <div class="blog-post-admin-divisor"></div>


                    <!-- CURTIDAS -->
                    <div class="blog-post-admin-curtidas">

                        <span>♡</span>

                        <p>
                            {{ $post->curtidas_count }} 
                        </p>

                    </div>


                    <!-- COMENTÁRIOS -->
                    <section class="blog-post-admin-comentarios">

                        <h2>Comentários</h2>

                        @forelse($post->comentarios as $comentario)

                            <div class="blog-post-admin-comentario">

                                <strong>
                                    {{ $comentario->usuario->name }}
                                </strong>

                                <p>
                                    {{ $comentario->comentario }}
                                </p>

                            </div>

                        @empty

                            <p class="blog-post-admin-sem-comentarios">
                                Ainda não há comentários.
                            </p>

                        @endforelse

                    </section>

                </div>

            </article>


        </div>

        <div class="blog-post-admin-voltar-area blog-post-admin-voltar-inferior">
    <a href="{{ route('admin.blog.index') }}" class="blog-post-admin-voltar">
        VOLTAR AO BLOG
    </a>
</div>

    </main>


    <!-- FOOTER ADMIN -->
    @include('admin._partials_admin.footer_admin')


    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
