<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Detalhes do Procedimento - Valéria Maciel</title>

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
        href="{{ asset('css/procedimento.css') }}"
    >

</head>

<body>

    @include('_partials.header')

    <h1>{{ $procedimento->nome }}</h1>

    <p>{{ $procedimento->descricao }}</p>

    <p>Preço: R$ {{ $procedimento->preco }}</p>

    <p>Duração: {{ $procedimento->duracao_minutos }} minutos</p>


    {{-- FAVORITOS --}}
    @auth

        @php
            $favoritado = \App\Models\Favorito::where('user_id', auth()->id())
                ->where('procedimento_id', $procedimento->id)
                ->exists();
        @endphp

        <form
            action="{{ route('cliente.favoritos.toggle', $procedimento->id) }}"
            method="POST"
        >

            @csrf
            <button type="submit" class="vm-agendamento-confirm">
    {{ $favoritado ? 'Favoritado' : 'Favoritar' }}
</button>


        </form>

    @endauth


    <a
        href="{{ route('cliente.agendamentos.index') }}"
        class="vm-agendamento-confirm"
    >
        Agendar Procedimento
    </a>


    <img
    src="{{ asset($procedimento->imagem) }}"
    alt="{{ $procedimento->nome }}"
>


    <div class="vm-procedimento-conteudo">

<h3>Cuidados</h3>
<p>{{ $procedimento->cuidados }}</p>

<h3>Contraindicações</h3>
<p>{{ $procedimento->contraindicacoes }}</p>

</div>

<a
    href="{{ route('cliente.procedimento.index') }}"
    class="vm-agendamento-confirm vm-voltar"
>
    Voltar aos Procedimentos
</a>

<div class="vm-espaco-footer"></div>

@include('_partials.footer')


    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    ></script>

</body>
<style>
    a.vm-agendamento-confirm {
    text-decoration: none !important;
}

a.vm-agendamento-confirm:hover {
    text-decoration: none !important;
}
</style>

</html>