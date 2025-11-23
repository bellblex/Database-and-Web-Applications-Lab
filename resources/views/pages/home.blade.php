@extends('layouts.marketing')

@section('title', 'Atlas | Plataforma moderna de gestão de projetos')

@php
    $features = [
        [
            'title' => 'Quadros inteligentes',
            'copy' => 'Organiza projetos em quadros responsivos com prioridades visuais, etiquetas e estados personalizados.',
        ],
        [
            'title' => 'Rotinas automatizadas',
            'copy' => 'Garante alinhamento diário com resumos inteligentes, notificações e automações simples.',
        ],
        [
            'title' => 'Insights em tempo real',
            'copy' => 'Acompanha carga da equipa, progresso e riscos num só painel com filtros intuitivos.',
        ],
    ];

    $workflow = [
        [
            'title' => 'Planear',
            'copy' => 'Define objetivos, OKRs e dependências para cada sprint com templates reutilizáveis.',
        ],
        [
            'title' => 'Executar',
            'copy' => 'Divide iniciativas em tarefas colaborativas com checklist, comentários e anexos.',
        ],
        [
            'title' => 'Aprender',
            'copy' => 'Analisa métricas de ciclo e gera recomendações acionáveis para o sprint seguinte.',
        ],
    ];
@endphp

@section('content')
    <div class="absolute -top-24 left-1/2 h-[480px] w-[480px] -translate-x-1/2 rounded-full bg-indigo-500/40 blur-[150px]"></div>
    <div class="absolute inset-y-0 -left-48 hidden h-[520px] w-[520px] rotate-12 rounded-[999px] bg-cyan-500/30 blur-[140px] md:block"></div>

    <header id="inicio" class="relative z-10">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-6 py-8">
            <a href="{{ route('home') }}" class="text-2xl font-semibold tracking-tight text-white">Atlas</a>
            <div class="hidden items-center gap-8 text-sm text-slate-200 md:flex">
                <a href="#produto" class="transition hover:text-white">Produto</a>
                <a href="#funcionalidades" class="transition hover:text-white">Funcionalidades</a>
                <a href="#fluxo" class="transition hover:text-white">Fluxo</a>
            </div>
            <div class="flex items-center gap-3 text-sm font-medium">
                @auth
                    <a href="{{ Auth::user()->isAdmin() ?  route('admin.dashboard') : route('dashboard')}}" class="rounded-full border border-white/30 px-4 py-2 text-white transition hover:border-white hover:bg-white/10">
                        Ir para o meu dashboard
                    </a>
                                       
                    
                @else
                    <a href="{{ route('login') }}" class="hidden rounded-full border border-white/30 px-4 py-2 text-white transition hover:border-white hover:bg-white/10 md:inline-flex">
                        Iniciar sessão
                    </a>
                    <a href="{{ route('register') }}" class="rounded-full bg-white px-4 py-2 text-slate-900 transition hover:bg-slate-100">
                        Criar conta
                    </a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="relative z-10 space-y-32 pb-24">
        <section id="produto" class="mx-auto max-w-5xl px-6 text-center">
            <p class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/5 px-5 py-2 text-sm text-slate-200">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                Projetos alinhados, equipas confiantes
            </p>
            <h1 class="mt-6 text-4xl font-semibold leading-tight text-white sm:text-5xl lg:text-6xl">
                A homepage que dá contexto claro a cada sprint e desbloqueia decisões rápidas.
            </h1>
            <p class="mt-6 text-lg text-slate-200 sm:text-xl">
                Atlas centraliza objetivos, progresso e colaboração para que a tua equipa saiba sempre o que importa agora.
                Menos ruído, mais impacto partilhado.
            </p>
            <div class="mt-10 flex flex-col items-center justify-center gap-4 text-sm font-semibold sm:flex-row">
                @auth
                   
                    <a href="{{ Auth::user()->isAdmin() ?  route('admin.dashboard') : route('dashboard')}}" class="w-full rounded-full bg-white px-6 py-3 text-center text-slate-900 transition hover:bg-slate-100 sm:w-auto">
                        Entrar no painel
                    </a>
                @else
                    <a href="{{ route('register') }}" class="w-full rounded-full bg-white px-6 py-3 text-center text-slate-900 transition hover:bg-slate-100 sm:w-auto">
                        Começar gratuitamente
                    </a>
                    <a href="{{ route('login') }}" class="w-full rounded-full border border-white/30 px-6 py-3 text-center text-white transition hover:border-white hover:bg-white/10 sm:w-auto">
                        Já tenho conta
                    </a>
                @endauth
            </div>
            <div class="mt-16 grid gap-6 rounded-3xl border border-white/10 bg-white/5 p-8 text-left text-slate-100 sm:grid-cols-3">
                <div>
                    <p class="text-3xl font-semibold text-white">+32%</p>
                    <p class="mt-2 text-sm text-slate-300">Tempo de ciclo reduzido após dois sprints.</p>
                </div>
                <div>
                    <p class="text-3xl font-semibold text-white">98%</p>
                    <p class="mt-2 text-sm text-slate-300">Objetivos atualizados semanalmente.</p>
                </div>
                <div>
                    <p class="text-3xl font-semibold text-white">24h</p>
                    <p class="mt-2 text-sm text-slate-300">Para a equipa ficar a par de um novo projeto.</p>
                </div>
            </div>
        </section>

        <section id="funcionalidades" class="mx-auto max-w-6xl px-6">
            <div class="grid gap-10 rounded-3xl border border-white/10 bg-white/5 px-8 py-12 lg:grid-cols-[1.1fr_0.9fr]">
                <div>
                    <p class="text-sm uppercase tracking-[0.2em] text-cyan-300">Funcionalidades</p>
                    <h2 class="mt-4 text-3xl font-semibold text-white sm:text-4xl">
                        Torna o estado do projeto visível, navegável e inspirador.
                    </h2>
                    <p class="mt-4 text-base text-slate-200">
                        Atlas combina visão estratégica e execução diária num só espaço. Configura dashboards, sincroniza equipas
                        híbridas e partilha contexto com cada stakeholder.
                    </p>
                </div>
                <div class="rounded-2xl border border-white/5 bg-slate-900/50 p-6">
                    <p class="text-sm font-medium text-emerald-400">Novo</p>
                    <p class="mt-3 text-lg font-semibold text-white">Assistente de alinhamento</p>
                    <p class="mt-2 text-sm text-slate-300">
                        Resumos automáticos das reuniões diárias e alertas quando prioridades mudam.
                    </p>
                    <dl class="mt-6 space-y-4 text-sm text-slate-200">
                        <div class="flex items-start justify-between gap-2">
                            <dt>Idiomas suportados</dt>
                            <dd class="font-semibold text-white">7</dd>
                        </div>
                        <div class="flex items-start justify-between gap-2">
                            <dt>Integrações</dt>
                            <dd class="font-semibold text-white">Slack, Notion, Jira</dd>
                        </div>
                        <div class="flex items-start justify-between gap-2">
                            <dt>Disponibilidade</dt>
                            <dd class="font-semibold text-white">Beta privado</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ($features as $feature)
                    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
                        <p class="text-sm font-semibold text-cyan-300">{{ $feature['title'] }}</p>
                        <p class="mt-3 text-base text-slate-100">{{ $feature['copy'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section id="fluxo" class="mx-auto max-w-6xl px-6">
            <div class="rounded-3xl border border-white/10 bg-gradient-to-br from-slate-900/80 to-slate-900/40 p-10">
                <p class="text-sm uppercase tracking-[0.2em] text-rose-300">Fluxo contínuo</p>
                <h2 class="mt-4 text-3xl font-semibold text-white sm:text-4xl">Planeia, entrega e aprende num só ritmo.</h2>
                <div class="mt-10 grid gap-8 md:grid-cols-3">
                    @foreach ($workflow as $index => $step)
                        <div class="rounded-2xl border border-white/5 bg-white/5 p-6">
                            <p class="text-sm font-semibold text-white/70">0{{ $index + 1 }}</p>
                            <h3 class="mt-4 text-xl font-semibold text-white">{{ $step['title'] }}</h3>
                            <p class="mt-2 text-sm text-slate-200">{{ $step['copy'] }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="mt-10 flex flex-col gap-4 text-sm text-slate-200 lg:flex-row lg:items-center lg:justify-between">
                    <p>Atlas regista automaticamente decisões, estados e aprendizados, reduzindo o tempo gasto em mensagens.</p>
                    <a href="{{ route('login') }}" class="w-full rounded-full bg-white px-5 py-3 text-center text-slate-900 font-semibold transition hover:bg-slate-100 lg:w-auto">
                        Ver dashboard em ação
                    </a>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-5xl px-6 text-center">
            <div class="rounded-3xl border border-white/10 bg-white/5 px-8 py-12">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-cyan-300">Sê o próximo caso de sucesso</p>
                <h2 class="mt-4 text-3xl font-semibold text-white sm:text-4xl">Uma homepage criada para equipas modernas.</h2>
                <p class="mt-4 text-lg text-slate-200">
                    Dá boas-vindas a novas iniciativas com clareza, storytelling e dados reais. Atlas transforma o início da jornada
                    num convite para colaborar.
                </p>
                <div class="mt-8 flex flex-col gap-4 font-semibold sm:flex-row sm:justify-center">
                    <a href="{{ route('register') }}" class="rounded-full bg-white px-6 py-3 text-slate-900 transition hover:bg-slate-100">
                        Criar conta gratuita
                    </a>
                    <a href="{{ route('login') }}" class="rounded-full border border-white/30 px-6 py-3 text-white transition hover:border-white hover:bg-white/10">
                        Já utilizo o Atlas
                    </a>
                </div>
            </div>
        </section>
    </main>
@endsection
