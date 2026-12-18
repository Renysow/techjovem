@extends('layouts.app')

@section('title', 'TechJovem — Entrar')

@section('content')
<div class="login-wrap">
    <section class="login-intro">
        <div class="marca"><span class="ponto">●</span> TechJovem</div>
        <h1 style="margin-top: 2rem;">Descubra qual trilha da tecnologia combina com você.</h1>
        <p>Responda um quiz rápido sobre seus gostos e receba uma recomendação de carreira em TI, com um roadmap de estudos gratuito para começar hoje mesmo.</p>
        <div class="trilhas-legenda">
            <span class="legenda-chip">Front-end</span>
            <span class="legenda-chip">Back-end</span>
            <span class="legenda-chip">Ciência de Dados</span>
            <span class="legenda-chip">Cibersegurança</span>
            <span class="legenda-chip">Suporte / Redes</span>
        </div>
    </section>

    <section class="login-form-side">
        <div class="painel card-form">
            <div class="tabs">
                <button class="tab-btn {{ old('form_type', 'login') === 'login' ? 'ativa' : '' }}" id="tab-login" type="button">Entrar</button>
                <button class="tab-btn {{ old('form_type') === 'cadastro' ? 'ativa' : '' }}" id="tab-cadastro" type="button">Criar conta</button>
            </div>

            <div class="form-tela {{ old('form_type', 'login') === 'login' ? 'ativa' : '' }}" id="tela-login">
                <h2>Bem-vindo de volta</h2>
                <p class="sub">Entre para continuar sua trilha.</p>
                @if ($errors->any() && old('form_type', 'login') === 'login')
                    <div class="form-msg erro">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <input type="hidden" name="form_type" value="login">
                    <div class="campo">
                        <label for="login-email">E-mail</label>
                        <input type="email" id="login-email" name="email" value="{{ old('email') }}" required autocomplete="email">
                    </div>
                    <div class="campo">
                        <label for="login-senha">Senha</label>
                        <input type="password" id="login-senha" name="password" required autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Entrar</button>
                </form>
            </div>

            <div class="form-tela {{ old('form_type') === 'cadastro' ? 'ativa' : '' }}" id="tela-cadastro">
                <h2>Criar sua conta</h2>
                <p class="sub">Leva menos de um minuto.</p>
                @if ($errors->any() && old('form_type') === 'cadastro')
                    <div class="form-msg erro">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('register.store') }}">
                    @csrf
                    <input type="hidden" name="form_type" value="cadastro">
                    <div class="campo">
                        <label for="cad-nome">Nome</label>
                        <input type="text" id="cad-nome" name="name" value="{{ old('name') }}" required autocomplete="name">
                    </div>
                    <div class="campo">
                        <label for="cad-email">E-mail</label>
                        <input type="email" id="cad-email" name="email" value="{{ old('email') }}" required autocomplete="email">
                    </div>
                    <div class="campo">
                        <label for="cad-senha">Senha</label>
                        <input type="password" id="cad-senha" name="password" required minlength="6" autocomplete="new-password">
                    </div>
                    <div class="campo">
                        <label for="cad-senha-confirmacao">Confirmar senha</label>
                        <input type="password" id="cad-senha-confirmacao" name="password_confirmation" required minlength="6" autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Criar conta</button>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
const tabLogin = document.getElementById('tab-login');
const tabCadastro = document.getElementById('tab-cadastro');
const telaLogin = document.getElementById('tela-login');
const telaCadastro = document.getElementById('tela-cadastro');
function trocar(paraCadastro) {
    tabCadastro.classList.toggle('ativa', paraCadastro);
    tabLogin.classList.toggle('ativa', !paraCadastro);
    telaCadastro.classList.toggle('ativa', paraCadastro);
    telaLogin.classList.toggle('ativa', !paraCadastro);
}
tabLogin.addEventListener('click', () => trocar(false));
tabCadastro.addEventListener('click', () => trocar(true));
</script>
@endpush
