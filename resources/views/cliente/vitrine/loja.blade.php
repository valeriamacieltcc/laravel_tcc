<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Loja - Valéria Maciel</title>

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Parisienne&family=Playfair+Display+SC:wght@400;600&display=swap"
        rel="stylesheet"
    >

    <!-- BOOTSTRAP -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="{{ asset('css/home.css') }}"
    >

    <link
        rel="stylesheet"
        href="{{ asset('css/style.css') }}"
    >

</head>


<body>
    

@include('_partials.header')


<main class="container-vitrine">


    <!-- TOPO -->

    <div class="topo-vitrine">

        <h1>
            Nossa Vitrine
        </h1>

        <p>
            Conheça nossos produtos disponíveis.
        </p>

    </div>


    <!-- PESQUISA E CATEGORIAS -->

    <div class="vitrine-filtros">


        <form
            action="{{ route('cliente.vitrine.index') }}"
            method="GET"
            class="form-pesquisa"
        >

            <div class="campo-pesquisa">

                <input
                    type="text"
                    name="pesquisa"
                    value="{{ $pesquisa }}"
                    placeholder="Pesquisar produto..."
                >

                <button
                    type="submit"
                    class="botao-pesquisa"
                >

                    <img
                        src="{{ asset('imagem/lupa-arredondada.png') }}"
                        alt="Pesquisar"
                    >

                </button>

            </div>


            @if($categoria && $categoria !== 'Todos')

                <input
                    type="hidden"
                    name="categoria"
                    value="{{ $categoria }}"
                >

            @endif

        </form>


        <!-- CATEGORIAS -->

        <div class="categorias">

            @foreach($categorias as $item)

                <a
                    href="{{ route('cliente.vitrine.index', [
                        'categoria' => $item === 'Todos' ? null : $item,
                        'pesquisa' => $pesquisa
                    ]) }}"
                    class="categoria-btn
                        {{ (!$categoria && $item === 'Todos') || $categoria === $item ? 'ativo' : '' }}"
                >

                    {{ $item }}

                </a>

            @endforeach

        </div>

    </div>


    <!-- PRODUTOS -->

    @if($vitrine->count() > 0)

        <section class="produtos">


            @foreach($vitrine as $produto)

                <div class="produto-card">


                    <!-- IMAGEM -->

                    @if($produto->imagem)

                        <img
                            src="{{ $produto->imagem }}"
                            alt="{{ $produto->nome }}"
                        >

                    @else

                        <div class="sem-produtos">

                            Imagem não disponível.

                        </div>

                    @endif


                    <!-- INFORMAÇÕES -->

                    <div class="produto-body">


                        @if($produto->marca)

                            <span class="marca">

                                {{ $produto->marca }}

                            </span>

                        @endif


                        @if($produto->categoria)

                            <span class="categoria-produto">

                                {{ $produto->categoria }}

                            </span>

                        @endif


                        <h3>

                            {{ $produto->nome }}

                        </h3>


                        @if($produto->descricao)

                            <p class="descricao">

                                {{ $produto->descricao }}

                            </p>

                        @endif


                        <h2 class="preco">

                            R$
                            {{ number_format(
                                $produto->preco,
                                2,
                                ',',
                                '.'
                            ) }}

                        </h2>


                        <!-- BOTÃO VER MAIS -->

                        <div class="produto-footer">

                            <a
                                href="{{ route('cliente.vitrine.show', ['id' => $produto->id]) }}"
                                class="botao-contato"
                            >

                                VER MAIS

                            </a>

                        </div>


                    </div>

                </div>

            @endforeach


        </section>


    @else


        <!-- NENHUM PRODUTO -->

        <div class="sem-produtos">

            @if($pesquisa || ($categoria && $categoria !== 'Todos'))

                Nenhum produto encontrado para sua pesquisa.

                <br>

                <a href="{{ route('cliente.vitrine.index') }}">

                    Ver todos os produtos

                </a>

            @else

                Nenhum produto disponível no momento.

            @endif

        </div>


    @endif


    <!-- PAGINAÇÃO -->

    <div class="paginacao">

        {{ $vitrine->links() }}

    </div>


</main>


@include('_partials.footer')


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>