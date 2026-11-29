
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Produto | Valéria Maciel Estética</title>

    <!-- FONTES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Parisienne&family=Playfair+Display+SC&display=swap" rel="stylesheet">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body>

@include('admin._partials_admin.header_admin')

<main class="produto-visualizacao">

    <div class="produto-visualizacao-container">

        <!-- CABEÇALHO -->
        <header class="produto-visualizacao-header">

            <span>VITRINE ADMINISTRATIVA</span>

            <h1>{{ $vitrine->nome }}</h1>

            <p>Detalhes do produto</p>

        </header>

        <!-- PRODUTO -->
        <section class="produto-visualizacao-conteudo">

            <!-- IMAGEM -->
            <div class="produto-visualizacao-foto">

                @if($vitrine->imagem)

                    <img
                        src="{{ $vitrine->imagem }}"
                        alt="{{ $vitrine->nome }}"
                    >

                @else

                    <div class="produto-visualizacao-sem-foto">
                        Imagem não disponível
                    </div>

                @endif

            </div>

            <!-- INFORMAÇÕES -->
            <div class="produto-visualizacao-dados">

                <div class="produto-visualizacao-identificacao">
                    <span>INFORMAÇÕES DO PRODUTO</span>
                    <h2>{{ $vitrine->nome }}</h2>
                </div>

                <div class="produto-visualizacao-campo">
                    <span>Marca</span>
                    <p>{{ $vitrine->marca ?: 'Não informada' }}</p>
                </div>

                <div class="produto-visualizacao-campo">
                    <span>Categoria</span>
                    <p>{{ $vitrine->categoria ?? 'Não informada' }}</p>
                </div>

                <div class="produto-visualizacao-campo">
                    <span>Descrição</span>
                    <p>{{ $vitrine->descricao ?: 'Sem descrição cadastrada.' }}</p>
                </div>

                <div class="produto-visualizacao-preco">
                    <span>Preço</span>
                    <strong>
                        R$ {{ number_format($vitrine->preco, 2, ',', '.') }}
                    </strong>
                </div>

                <div class="produto-visualizacao-campo">
                    <span>Disponibilidade</span>

                    @if($vitrine->disponivel)
                        <p class="produto-visualizacao-status status-disponivel">
                            Disponível
                        </p>
                    @else
                        <p class="produto-visualizacao-status status-indisponivel">
                            Indisponível
                        </p>
                    @endif
                </div>

                <div class="produto-visualizacao-campo">
                    <span>Link para contato</span>

                    @if($vitrine->link_contato)
                        <a
                            href="{{ $vitrine->link_contato }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="produto-visualizacao-link"
                        >
                            Acessar link de contato
                        </a>
                    @else
                        <p>Não informado</p>
                    @endif
                </div>

            </div>

        </section>

        <!-- AÇÕES -->
        <div class="produto-visualizacao-acoes">

            <a
                href="{{ route('admin.vitrine.index') }}"
                class="produto-visualizacao-voltar"
            >
                VOLTAR
            </a>

            <a
                href="{{ route('admin.vitrine.edit', $vitrine) }}"
                class="produto-visualizacao-editar"
            >
                EDITAR PRODUTO
            </a>

        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@include('admin._partials_admin.footer_admin')

</body>
</html>
