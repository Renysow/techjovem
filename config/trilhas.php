<?php

return [
    'frontend' => [
        'nome' => 'Front-end',
        'cor' => 'var(--trilha-frontend)',
        'resumo' => 'Você curte deixar as coisas bonitas e fáceis de usar.',
        'descricao' => 'Você tem perfil para Front-end: a área que cuida da parte visual e interativa dos sites e aplicativos — tudo o que o usuário vê e clica na tela.',
        'roadmap' => [
            ['titulo' => 'Fundamentos de HTML e CSS', 'descricao' => 'Aprenda a estruturar páginas e estilizá-las do zero.', 'link' => 'https://www.freecodecamp.org/portuguese/learn/2022/responsive-web-design/', 'linkTexto' => 'freeCodeCamp — Design Responsivo'],
            ['titulo' => 'JavaScript na prática', 'descricao' => 'Dê vida às páginas com interatividade e lógica.', 'link' => 'https://developer.mozilla.org/pt-BR/docs/Web/JavaScript', 'linkTexto' => 'MDN Web Docs — JavaScript'],
            ['titulo' => 'Um framework moderno', 'descricao' => 'Explore React, uma das bibliotecas mais usadas do mercado.', 'link' => 'https://pt-br.react.dev/learn', 'linkTexto' => 'React.dev — Aprenda React'],
            ['titulo' => 'Monte um portfólio', 'descricao' => 'Publique projetos próprios para mostrar seu trabalho.', 'link' => 'https://www.freecodecamp.org/portuguese/', 'linkTexto' => 'freeCodeCamp — Certificações gratuitas'],
        ],
    ],
    'backend' => [
        'nome' => 'Back-end',
        'cor' => 'var(--trilha-backend)',
        'resumo' => 'Você gosta de resolver problemas com lógica e organização.',
        'descricao' => 'Você tem perfil para Back-end: a área responsável pelas regras, dados e funcionamento interno dos sistemas — o motor por trás da tela.',
        'roadmap' => [
            ['titulo' => 'Lógica de programação', 'descricao' => 'Domine variáveis, laços e estruturas de decisão.', 'link' => 'https://www.cursoemvideo.com/curso/logica-de-programacao-algoritmo/', 'linkTexto' => 'Curso em Vídeo — Lógica de Programação'],
            ['titulo' => 'Uma linguagem de back-end', 'descricao' => 'Python ou JavaScript (Node.js) são ótimos pontos de partida.', 'link' => 'https://www.cursoemvideo.com/curso/python-mundo-1/', 'linkTexto' => 'Curso em Vídeo — Python'],
            ['titulo' => 'Bancos de dados', 'descricao' => 'Aprenda a guardar e consultar informações com SQL.', 'link' => 'https://www.freecodecamp.org/portuguese/learn/relational-database/', 'linkTexto' => 'freeCodeCamp — Banco de Dados Relacional'],
            ['titulo' => 'Construa uma API', 'descricao' => 'Crie um serviço simples que outros sistemas possam usar.', 'link' => 'https://www.freecodecamp.org/portuguese/learn/back-end-development-and-apis/', 'linkTexto' => 'freeCodeCamp — APIs e Back-end'],
        ],
    ],
    'dados' => [
        'nome' => 'Ciência de Dados',
        'cor' => 'var(--trilha-dados)',
        'resumo' => 'Você gosta de números, padrões e tirar conclusões de informações.',
        'descricao' => 'Você tem perfil para Ciência de Dados: a área que transforma grandes volumes de informação em respostas e previsões úteis.',
        'roadmap' => [
            ['titulo' => 'Estatística e lógica', 'descricao' => 'Entenda os conceitos que sustentam a análise de dados.', 'link' => 'https://www.khanacademy.org/math/statistics-probability', 'linkTexto' => 'Khan Academy — Estatística e Probabilidade'],
            ['titulo' => 'Python para dados', 'descricao' => 'Aprenda a linguagem mais usada para análise de dados.', 'link' => 'https://www.kaggle.com/learn/python', 'linkTexto' => 'Kaggle Learn — Python'],
            ['titulo' => 'Análise de dados', 'descricao' => 'Pratique com bibliotecas como pandas e visualizações.', 'link' => 'https://www.kaggle.com/learn/pandas', 'linkTexto' => 'Kaggle Learn — Pandas'],
            ['titulo' => 'Primeiros passos em Machine Learning', 'descricao' => 'Entenda como computadores aprendem a partir de dados.', 'link' => 'https://www.kaggle.com/learn/intro-to-machine-learning', 'linkTexto' => 'Kaggle Learn — Introdução a Machine Learning'],
        ],
    ],
    'seguranca' => [
        'nome' => 'Cibersegurança',
        'cor' => 'var(--trilha-seguranca)',
        'resumo' => 'Você gosta de entender como as coisas quebram para protegê-las.',
        'descricao' => 'Você tem perfil para Cibersegurança: a área que protege sistemas, dados e pessoas contra ataques e vulnerabilidades.',
        'roadmap' => [
            ['titulo' => 'Fundamentos de redes', 'descricao' => 'Entenda como computadores se comunicam antes de protegê-los.', 'link' => 'https://www.netacad.com/pt/courses/networking/networking-basics', 'linkTexto' => 'Cisco Networking Academy — Fundamentos de Redes'],
            ['titulo' => 'Fundamentos de segurança', 'descricao' => 'Conheça os principais conceitos e tipos de ameaças.', 'link' => 'https://tryhackme.com/path/outline/introtocyber', 'linkTexto' => 'TryHackMe — Introdução à Cibersegurança'],
            ['titulo' => 'Prática em ambiente seguro', 'descricao' => 'Resolva desafios práticos em laboratórios controlados.', 'link' => 'https://tryhackme.com/', 'linkTexto' => 'TryHackMe — Salas gratuitas'],
            ['titulo' => 'Boas práticas e certificações', 'descricao' => 'Explore trilhas introdutórias reconhecidas pelo mercado.', 'link' => 'https://www.cybrary.it/catalog/', 'linkTexto' => 'Cybrary — Catálogo de cursos'],
        ],
    ],
    'suporte' => [
        'nome' => 'Suporte / Redes',
        'cor' => 'var(--trilha-suporte)',
        'resumo' => 'Você gosta de mexer com hardware e resolver problemas na hora.',
        'descricao' => 'Você tem perfil para Suporte e Redes: a área que mantém computadores, redes e infraestrutura funcionando no dia a dia.',
        'roadmap' => [
            ['titulo' => 'Fundamentos de hardware', 'descricao' => 'Entenda como os componentes de um computador funcionam.', 'link' => 'https://www.cursoemvideo.com/curso/manutencao-de-computadores/', 'linkTexto' => 'Curso em Vídeo — Manutenção de Computadores'],
            ['titulo' => 'Fundamentos de redes', 'descricao' => 'Aprenda como redes locais e a internet funcionam.', 'link' => 'https://www.netacad.com/pt/courses/networking/networking-basics', 'linkTexto' => 'Cisco Networking Academy — Fundamentos de Redes'],
            ['titulo' => 'Sistemas operacionais', 'descricao' => 'Pratique administração básica de Windows e Linux.', 'link' => 'https://www.netacad.com/pt/courses/os-it/ndg-linux-unhatched', 'linkTexto' => 'Cisco Networking Academy — Introdução ao Linux'],
            ['titulo' => 'Primeira certificação', 'descricao' => 'Explore o caminho para certificações de entrada no mercado.', 'link' => 'https://www.netacad.com/pt', 'linkTexto' => 'Cisco Networking Academy — Cursos gratuitos'],
        ],
    ],
];
