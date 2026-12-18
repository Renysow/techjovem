@extends('layouts.app')

@section('title', 'TechJovem — Sua trilha começa aqui')

@section('content')
<div class="container">
    <header class="topbar">
        <div class="marca"><span class="ponto">●</span> TechJovem</div>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-ghost" type="submit">Sair</button></form>
    </header>

    <section class="hero">
        <span class="kicker">Olá, {{ explode(' ', auth()->user()->name)[0] }} 👋</span>
        <h1>O mercado de tecnologia tem espaço para o seu jeito de pensar.</h1>
        <p class="lead">Não existe um único caminho em TI. Existem várias trilhas — cada uma valoriza um tipo diferente de talento. Em poucos minutos, descubra qual delas combina mais com você.</p>
        <div class="hero-cta">
            @if ($resultado)
                <a href="{{ route('resultado.show') }}" class="btn btn-primary">Ver meu resultado</a>
                <a href="{{ route('quiz.index') }}" style="font-size: .85rem;">Refazer o quiz</a>
            @else
                <a href="{{ route('quiz.index') }}" class="btn btn-primary">Iniciar Quiz</a>
                <span style="font-size: .85rem; color: var(--text-muted);">Leva cerca de 3 minutos</span>
            @endif
        </div>
    </section>

    <div class="stats-row">
        <div class="stat"><div class="num">+1</div><div class="lbl">vaga em aberto para cada profissional qualificado em muitas áreas de TI no Brasil</div></div>
        <div class="stat"><div class="num">5</div><div class="lbl">trilhas de carreira diferentes para explorar neste simulador</div></div>
        <div class="stat"><div class="num">0%</div><div class="lbl">de experiência prévia necessária para começar a estudar hoje</div></div>
    </div>

    <section class="trilhas-preview">
        <h2>As trilhas que você pode descobrir</h2>
        <div class="trilhas-grid">
            @foreach ($trilhas as $chave => $trilha)
                <div class="trilha-mini" style="--cor: {{ $trilha['cor'] }}">
                    <h3>{{ $trilha['nome'] }}</h3>
                    <p>{{ $trilha['resumo'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <div class="rodape">TechJovem · Projeto de Extensão &amp; Computação em Nuvem</div>
</div>
@endsection
