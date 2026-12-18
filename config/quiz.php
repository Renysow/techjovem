<?php

return [
    'perguntas' => [
        [
            'pergunta' => 'Num trabalho em grupo, você prefere ficar responsável por...',
            'opcoes' => [
                ['texto' => 'Deixar a apresentação ou o site do grupo bonito e organizado', 'pontos' => ['frontend' => 2]],
                ['texto' => 'Organizar a lógica e as regras de como tudo vai funcionar', 'pontos' => ['backend' => 2]],
                ['texto' => 'Analisar os dados da pesquisa e tirar conclusões', 'pontos' => ['dados' => 2]],
                ['texto' => 'Cuidar para que nada dê errado ou vaze informação', 'pontos' => ['seguranca' => 2]],
            ],
        ],
        [
            'pergunta' => 'Quando um computador ou celular trava, você...',
            'opcoes' => [
                ['texto' => 'Tenta reiniciar e entender fisicamente o que pode ter acontecido', 'pontos' => ['suporte' => 2]],
                ['texto' => 'Fica curioso sobre como alguém poderia ter causado isso de propósito', 'pontos' => ['seguranca' => 2]],
                ['texto' => 'Pensa em como o programa foi construído por dentro', 'pontos' => ['backend' => 1, 'dados' => 1]],
                ['texto' => 'Não liga muito, prefere pensar em como a tela poderia ser mais simples de usar', 'pontos' => ['frontend' => 2]],
            ],
        ],
        [
            'pergunta' => 'Qual tipo de desafio parece mais interessante para você?',
            'opcoes' => [
                ['texto' => 'Criar uma tela interativa e responsiva para um app', 'pontos' => ['frontend' => 2]],
                ['texto' => 'Criar o sistema que calcula e guarda as informações por trás do app', 'pontos' => ['backend' => 2]],
                ['texto' => 'Descobrir um padrão escondido em uma planilha cheia de números', 'pontos' => ['dados' => 2]],
                ['texto' => 'Encontrar uma falha de segurança antes que alguém mal-intencionado a use', 'pontos' => ['seguranca' => 2]],
            ],
        ],
        [
            'pergunta' => 'Você está montando um computador. O que mais te empolga?',
            'opcoes' => [
                ['texto' => 'Encaixar as peças e configurar tudo até funcionar perfeitamente', 'pontos' => ['suporte' => 2]],
                ['texto' => 'Instalar o sistema e configurar a rede de internet', 'pontos' => ['suporte' => 1, 'seguranca' => 1]],
                ['texto' => 'Pensar em qual software rodará bem nessa máquina', 'pontos' => ['backend' => 1, 'frontend' => 1]],
                ['texto' => 'Imaginar quantos dados esse computador vai conseguir processar', 'pontos' => ['dados' => 2]],
            ],
        ],
        [
            'pergunta' => 'Numa rede social, o que mais chama sua atenção?',
            'opcoes' => [
                ['texto' => 'O design, as cores e como os botões estão organizados', 'pontos' => ['frontend' => 2]],
                ['texto' => 'Como o feed decide o que te mostrar', 'pontos' => ['dados' => 2]],
                ['texto' => 'Como os dados de milhões de pessoas são guardados com segurança', 'pontos' => ['seguranca' => 2]],
                ['texto' => 'Como o aplicativo consegue enviar sua mensagem tão rápido', 'pontos' => ['backend' => 2]],
            ],
        ],
        [
            'pergunta' => 'Seu jeito de resolver problemas é mais parecido com...',
            'opcoes' => [
                ['texto' => 'Testar visualmente até encontrar o que funciona melhor', 'pontos' => ['frontend' => 2]],
                ['texto' => 'Montar um passo a passo lógico até chegar na solução', 'pontos' => ['backend' => 2]],
                ['texto' => 'Juntar informações e comparar números antes de decidir', 'pontos' => ['dados' => 2]],
                ['texto' => 'Pensar em tudo que pode dar errado antes de agir', 'pontos' => ['seguranca' => 2]],
            ],
        ],
        [
            'pergunta' => 'Qual matéria da escola combina mais com você?',
            'opcoes' => [
                ['texto' => 'Artes ou Design', 'pontos' => ['frontend' => 2]],
                ['texto' => 'Matemática e Lógica', 'pontos' => ['backend' => 1, 'dados' => 1]],
                ['texto' => 'Estatística ou Pesquisa', 'pontos' => ['dados' => 2]],
                ['texto' => 'Física ou áreas técnicas que envolvem equipamentos', 'pontos' => ['suporte' => 2]],
            ],
        ],
        [
            'pergunta' => 'Se você fosse ajudar alguém agora, preferiria...',
            'opcoes' => [
                ['texto' => 'Configurar o computador ou o Wi-Fi de alguém da família', 'pontos' => ['suporte' => 2]],
                ['texto' => 'Ensinar alguém a criar senhas mais seguras', 'pontos' => ['seguranca' => 2]],
                ['texto' => 'Ajudar a organizar uma tabela de gastos em planilha', 'pontos' => ['dados' => 2]],
                ['texto' => 'Ajudar a deixar um trabalho escolar mais bonito visualmente', 'pontos' => ['frontend' => 2]],
            ],
        ],
    ],
];
