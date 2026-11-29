
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Publicação | Valéria Maciel Estética</title>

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

    <!-- CSS ADMINISTRATIVO -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

</head>

<body>


    @include('admin._partials_admin.header_admin')

    <main class="blog-editar-admin">

        <div class="blog-editar-container">
            <header class="blog-editar-cabecalho">
    <span class="blog-editar-identificacao">
        ÁREA ADMINISTRATIVA · BLOG
    </span>

    <h1>EDIÇÃO DO BLOG</h1>

    <p>
        Atualize os conteúdos e mantenha o espaço sempre renovado.
    </p>

    <div class="blog-editar-linha"></div>
</header>

            <div class="blog-editar-card">

                <form
                    action="{{ route('admin.blog.update', ['blog' => $post->id]) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf
                    @method('PUT')

                    <!-- TÍTULO -->
                    <div class="blog-editar-campo">

                        <label for="titulo" class="form-label">
                            Título
                        </label>

                        <input
                            type="text"
                            name="titulo"
                            id="titulo"
                            class="form-control"
                            value="{{ old('titulo', $post->titulo) }}"
                            required
                        >

                        @error('titulo')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <!-- CATEGORIA -->
                    <div class="blog-editar-campo">

                        <label for="categoria" class="form-label">
                            Categoria
                        </label>

                        <select
                            name="categoria"
                            id="categoria"
                            class="form-control"
                            required
                        >
                            <option value="">Selecione uma categoria</option>

                            <option value="Dicas" {{ old('categoria', $post->categoria) == 'Dicas' ? 'selected' : '' }}>
                                Dicas
                            </option>

                            <option value="Pele" {{ old('categoria', $post->categoria) == 'Pele' ? 'selected' : '' }}>
                                Pele
                            </option>

                            <option value="Cabelo" {{ old('categoria', $post->categoria) == 'Cabelo' ? 'selected' : '' }}>
                                Cabelo
                            </option>

                            <option value="Unhas" {{ old('categoria', $post->categoria) == 'Unhas' ? 'selected' : '' }}>
                                Unhas
                            </option>

                            <option value="Maquiagem" {{ old('categoria', $post->categoria) == 'Maquiagem' ? 'selected' : '' }}>
                                Maquiagem
                            </option>

                            <option value="Estética" {{ old('categoria', $post->categoria) == 'Estética' ? 'selected' : '' }}>
                                Estética
                            </option>

                            <option value="Cuidados" {{ old('categoria', $post->categoria) == 'Cuidados' ? 'selected' : '' }}>
                                Cuidados
                            </option>
                        </select>

                        @error('categoria')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <!-- IMAGEM ATUAL -->
                    @if($post->imagem)

                        <div class="blog-editar-campo">

                            <label class="form-label">
                                Imagem Atual
                            </label>

                            <div class="blog-editar-imagem-atual">
                                <img
                                    src="{{ asset('storage/' . $post->imagem) }}"
                                    alt="Imagem atual da publicação"
                                >
                            </div>

                        </div>

                    @endif

                    <!-- NOVA IMAGEM -->
                    <div class="blog-editar-campo">

                        <label for="imagem" class="form-label">
                            Nova Imagem
                        </label>

                        <input
                            type="file"
                            name="imagem"
                            id="imagem"
                            class="form-control"
                            accept="image/*"
                        >

                        @error('imagem')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <!-- CONTEÚDO -->
                    <div class="blog-editar-campo">

                        <label for="conteudo" class="form-label">
                            Conteúdo
                        </label>

                        <textarea
                            name="conteudo"
                            id="conteudo"
                            class="form-control"
                            rows="8"
                            required
                        >{{ old('conteudo', $post->conteudo) }}</textarea>

                        @error('conteudo')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <!-- VISIBILIDADE -->
                    <div class="blog-editar-publicacao">

                        <input
                            type="checkbox"
                            name="publicado"
                            value="1"
                            class="form-check-input"
                            id="publicado"
                            {{ old('publicado', $post->publicado) ? 'checked' : '' }}
                        >

                        <label
                            class="form-check-label"
                            for="publicado"
                        >
                            Publicação Visível no Blog
                        </label>

                    </div>

                    <!-- BOTÕES -->
                    <div class="blog-editar-acoes">

                        <button
                            type="submit"
                            class="blog-editar-salvar"
                        >
                            SALVAR ALTERAÇÕES
                        </button>

                        <a
                            href="{{ route('admin.blog.index') }}"
                            class="blog-editar-cancelar"
                        >
                            CANCELAR
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </main>

    @include('admin._partials_admin.footer_admin')

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
