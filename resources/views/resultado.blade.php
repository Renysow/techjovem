@extends('layouts.app')

@section('title', 'TechJovem — Seu resultado')

@push('head')
<style>:root { --cor-trilha: {{ $trilha['cor'] }}; }</style>
@endpush

@section('content')
<div class="container">
    <header class="topbar">
        <div class="marca"><span class="ponto">●</span> TechJovem</div>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-ghost" type="submit">Sair</button></form>
    </header>

    <section class="resultado-hero">
        <span class="kicker">A trilha que combina com você é</span>
        <h1>{{ $trilha['nome'] }}</h1>
        <p class="desc">{{ $trilha['descricao'] }}</p>
    </section>

    <div class="roadmap">
        @foreach ($trilha['roadmap'] as $i => $passo)
            <div class="passo">
                <div class="painel passo-card">
                    <div class="n">Passo {{ $i + 1 }}</div>
                    <h3>{{ $passo['titulo'] }}</h3>
                    <p>{{ $passo['descricao'] }}</p>
                    <a class="link-curso" href="{{ $passo['link'] }}" target="_blank" rel="noopener">{{ $passo['linkTexto'] }} ↗</a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="acoes-resultado">
        <form method="POST" action="{{ route('resultado.destroy') }}">@csrf @method('DELETE')<button class="btn btn-ghost" type="submit">Refazer o quiz</button></form>
        <a href="{{ route('home') }}" class="btn btn-primary">Voltar ao início</a>
    </div>

    <div class="rodape">TechJovem · Projeto de Extensão &amp; Computação em Nuvem</div>
</div>
@endsection
