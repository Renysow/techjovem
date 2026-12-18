# TechJovem

Projeto de extensão da UniNorte que ensina HTML, CSS e JavaScript a alunos do ensino médio, ajudando jovens a conhecer carreiras em tecnologia.

## O que é

O TechJovem foi desenvolvido em equipe por alunos de Ciência da Computação da UniNorte. A intervenção foi realizada com alunos do ensino médio, com aulas práticas de HTML, CSS e JavaScript e um quiz de trilhas de carreira que ajuda o aluno a descobrir áreas da tecnologia compatíveis com o seu perfil.

Este repositório contém o backend/sistema web do projeto, com cadastro e login de usuários, quiz e tela de resultado com a trilha recomendada.

## Tecnologias

- PHP / Laravel
- MySQL (configurável via `.env`; veja `.env.example`)
- HTML, CSS e JavaScript (Blade)
- Aplicativo Android integrado ao backend (parte do projeto em equipe)

## Minha participação

Participei da equipe do projeto e da apresentação do quiz de trilhas de carreira durante a intervenção com os alunos do ensino médio.

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

> Projeto acadêmico de extensão universitária (UniNorte), 2026.
