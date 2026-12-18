@extends('layouts.app')

@section('title', 'TechJovem — Quiz de Trilhas')

@section('content')
<div class="container">
    <header class="topbar">
        <div class="marca"><span class="ponto">●</span> TechJovem</div>
    </header>

    <form id="quiz-form" method="POST" action="{{ route('quiz.store') }}">
        @csrf
        <div class="quiz-shell">
            <div class="trilha-path" id="trilha-path"></div>
            <div class="quiz-contador" id="quiz-contador"></div>
            <div class="painel quiz-card">
                <h2 id="quiz-pergunta"></h2>
                <div class="opcoes" id="quiz-opcoes"></div>
            </div>
            @error('respostas')<div class="form-msg erro">{{ $message }}</div>@enderror
            <div class="quiz-nav">
                <button class="btn btn-ghost" type="button" id="btn-anterior">Voltar</button>
                <button class="btn btn-primary" type="button" id="btn-proximo" disabled>Próxima</button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>window.TECHJOVEM_PERGUNTAS = @json($perguntas);</script>
<script src="{{ asset('js/quiz.js') }}"></script>
@endpush
