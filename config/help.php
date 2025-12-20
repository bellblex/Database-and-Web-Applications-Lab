<?php

return [
    'topics' => [
        'dashboard' => [
            'title' => 'Navega rapidamente no painel',
            'description' => 'Vê o progresso global, pesquisa projetos e abre tarefas críticas a partir de um único lugar.',
            'tips' => [
                [
                    'title' => 'Pesquisa instantânea',
                    'body' => 'Utiliza o campo no topo para filtrar projetos e tarefas sem sair da página.',
                ],
                [
                    'title' => 'Atalhos do teclado',
                    'body' => 'Pressiona / para focar a pesquisa ou ? para ver a lista de atalhos suportados.',
                ],
                [
                    'title' => 'Cartões contextuais',
                    'body' => 'Os cartões à direita destacam tarefas recentes e membros ativos para ajudar na tomada de decisão.',
                ],
            ],
            'links' => [
                ['label' => 'Abrir lista de projetos', 'route' => 'projects'],
                ['label' => 'Ver o meu perfil', 'route' => 'profile'],
            ],
        ],
        'projects' => [
            'title' => 'Lista de projetos',
            'description' => 'Filtra, ordena e abre projetos para acompanhar o estado atual.',
            'tips' => [
                [
                    'title' => 'Filtros combinados',
                    'body' => 'Aplica pesquisa e estado ao mesmo tempo para encontrar o que precisas em segundos.',
                ],
                [
                    'title' => 'Favoritos',
                    'body' => 'Marca um projeto como favorito para o destacar no painel inicial.',
                ],
            ],
            'links' => [
                ['label' => 'Criar novo projeto', 'route' => 'projects.create'],
            ],
        ],
        'projects.show' => [
            'title' => 'Detalhes do projeto',
            'description' => 'Segue tarefas, membros e progresso com informação detalhada.',
            'tips' => [
                [
                    'title' => 'Visão para coordenadores',
                    'body' => 'Coordenadores conseguem ver e editar todas as tarefas; membros apenas as atribuídas.',
                ],
                [
                    'title' => 'Resumo inteligente',
                    'body' => 'O cabeçalho mostra percentagens e equipa ativa para um diagnóstico rápido.',
                ],
            ],
            'links' => [],
        ],
        'profile' => [
            'title' => 'Perfil e preferências',
            'description' => 'Atualiza dados pessoais, palavra-passe e foto numa única página.',
            'tips' => [
                [
                    'title' => 'Confirmação de segurança',
                    'body' => 'Ao alterar a palavra-passe, confirma com a versão atual para evitar alterações indevidas.',
                ],
                [
                    'title' => 'Gestão de sessão',
                    'body' => 'Usa a opção “Terminar sessão” em dispositivos partilhados para manter a conta protegida.',
                ],
            ],
            'links' => [
                ['label' => 'Voltar ao dashboard', 'route' => 'dashboard'],
            ],
        ],
        'admin.dashboard' => [
            'title' => 'Painel administrativo',
            'description' => 'Acompanha métricas, gere utilizadores e intervém rapidamente em projetos.',
            'tips' => [
                [
                    'title' => 'Suspender projetos',
                    'body' => 'Usa o botão “Suspender” para bloquear um projeto e guarda o motivo no registo.',
                ],
                [
                    'title' => 'Editar utilizadores',
                    'body' => 'Abre o modal de edição para atualizar permissões, bloquear ou remover contas.',
                ],
            ],
            'links' => [
                ['label' => 'Ver todos os utilizadores', 'route' => 'admin.dashboard', 'params' => ['tab' => 'users']],
            ],
        ],
    ],
];
