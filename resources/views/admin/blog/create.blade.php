
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nova Publicação | Valéria Maciel Estética</title>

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

    <main class="blog-criar-admin">

        <div class="blog-criar-container">
            <header class="blog-criar-cabecalho">
    <span class="blog-criar-identificacao">
        ÁREA ADMINISTRATIVA · BLOG
    </span>

    <h1>NOVA PUBLICAÇÃO</h1>

    <p>
        Compartilhe novidades, dicas e conteúdos com suas clientes.
    </p>

    <div class="blog-criar-linha"></div>
</header>

            <div class="blog-criar-card">

                <form
                    action="{{ route('admin.blog.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf

                    <!-- TÍTULO -->
                    <div class="mb-4">

                        <label for="titulo" class="form-label">
                            Título
                        </label>

                        <input
                            type="text"
                            name="titulo"
                            id="titulo"
                            class="form-control"
                            value="{{ old('titulo') }}"
                            required
                        >

                        @error('titulo')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <!-- CATEGORIA -->
                    <div class="mb-4">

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

                            <option value="Dicas" {{ old('categoria') == 'Dicas' ? 'selected' : '' }}>
                                Dicas
                            </option>

                            <option value="Pele" {{ old('categoria') == 'Pele' ? 'selected' : '' }}>
                                Pele
                            </option>

                            <option value="Cabelo" {{ old('categoria') == 'Cabelo' ? 'selected' : '' }}>
                                Cabelo
                            </option>

                            <option value="Unhas" {{ old('categoria') == 'Unhas' ? 'selected' : '' }}>
                                Unhas
                            </option>

                            <option value="Maquiagem" {{ old('categoria') == 'Maquiagem' ? 'selected' : '' }}>
                                Maquiagem
                            </option>

                            <option value="Estética" {{ old('categoria') == 'Estética' ? 'selected' : '' }}>
                                Estética
                            </option>

                            <option value="Cuidados" {{ old('categoria') == 'Cuidados' ? 'selected' : '' }}>
                                Cuidados
                            </option>

                        </select>

                        @error('categoria')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <!-- IMAGEM -->
                    <div class="mb-4">

                        <label for="imagem" class="form-label">
                            Imagem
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
                    <div class="mb-4">

                        <label for="conteudo" class="form-label">
                            Conteúdo
                        </label>

                        <textarea
                            name="conteudo"
                            id="conteudo"
                            class="form-control"
                            rows="8"
                            required
                        >{{ old('conteudo') }}</textarea>

                        @error('conteudo')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <!-- PUBLICAÇÃO IMEDIATA -->
                    <div class="form-check mb-4">

                        <input
                            type="checkbox"
                            name="publicado"
                            value="1"
                            class="form-check-input"
                            id="publicado"
                            {{ old('publicado', '1') == '1' ? 'checked' : '' }}
                        >

                        <label
                            class="form-check-label"
                            for="publicado"
                        >
                            Publicar imediatamente
                        </label>

                    </div>

                    <!-- BOTÕES -->
                    <div class="blog-criar-acoes">

                        <button
                            type="submit"
                            class="blog-criar-publicar"
                        >
                            PUBLICAR
                        </button>

                        <a
                            href="{{ route('admin.blog.index') }}"
                            class="blog-criar-cancelar"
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
