@extends('layouts.dashboard')

@section('title', 'Atlas · Perfil')

@section('content')
    @php
        $joinedAt = $user->created_at
            ? \Illuminate\Support\Carbon::parse($user->created_at)->format('d M Y')
            : null;
        $showPasswordFields = old('password') || old('current_password') || $errors->hasAny(['password', 'current_password']);
        $initialProfilePicUrl = old('remove_profile_pic') === '1'
            ? $defaultProfilePicUrl
            : $profilePicUrl;
    @endphp

    <div class="flex min-h-screen">
        @include('partials.sidebar', ['user' => $user])

        <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:gap-6">
                    <img
                        src="{{ $initialProfilePicUrl }}"
                        alt="Fotografia de perfil de {{ $user->username }}"
                        class="h-20 w-20 rounded-3xl object-cover ring-4 ring-white shadow-lg"
                        loading="lazy"
                    >
                    <div class="flex flex-col gap-1">
                        <p class="text-sm text-slate-500">Área pessoal</p>
                        <h1 class="text-3xl font-semibold text-slate-900">Perfil e preferências</h1>
                        <p class="text-sm text-slate-500">Ao manteres os teus dados atualizados garantes uma colaboração fluída em Atlas.</p>
                    </div>
                </div>
                <button type="button" data-open-profile-modal class="inline-flex h-12 items-center justify-center rounded-2xl bg-atlas-500 px-6 text-sm font-semibold text-white transition hover:bg-atlas-900">
                    Editar perfil
                </button>
            </div>

            @if (session('status'))
                <div class="mt-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <section class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm text-slate-500">Projetos ativos</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['projects'] }}</p>
                    <p class="text-xs text-slate-400">Onde tens participação direta</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm text-slate-500">Tarefas concluídas</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['completed_tasks'] }}</p>
                    <p class="text-xs text-slate-400">Snapshot do histórico recente</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm text-slate-500">Tarefas ativas</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['active_tasks'] }}</p>
                    <p class="text-xs text-slate-400">Acompanhamento em aberto</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm text-slate-500">Membro desde</p>
                    <p class="mt-3 text-2xl font-semibold text-slate-900">{{ $joinedAt ?? '—' }}</p>
                    <p class="text-xs text-slate-400">Data de criação da conta</p>
                </div>
            </section>

            <section class="mt-10 grid gap-6 lg:grid-cols-2">
                <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <header class="mb-6">
                        <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">Informação pessoal</p>
                        <h2 class="text-xl font-semibold text-slate-900">Identidade e contacto</h2>
                    </header>
                    <dl class="space-y-4 text-sm text-slate-600">
                        <div class="rounded-2xl border border-slate-100 px-4 py-3">
                            <dt class="text-xs font-semibold uppercase tracking-widest text-slate-400">Nome de utilizador</dt>
                            <dd class="text-base font-medium text-slate-900">{{ $user->username }}</dd>
                        </div>
                        <div class="rounded-2xl border border-slate-100 px-4 py-3">
                            <dt class="text-xs font-semibold uppercase tracking-widest text-slate-400">Email</dt>
                            <dd class="text-base font-medium text-slate-900">{{ $user->email }}</dd>
                        </div>
                        <div class="rounded-2xl border border-slate-100 px-4 py-3">
                            <dt class="text-xs font-semibold uppercase tracking-widest text-slate-400">Data de adesão</dt>
                            <dd class="text-base font-medium text-slate-900">{{ $joinedAt ?? 'Não disponível' }}</dd>
                        </div>
                    </dl>
                </article>

                <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <header class="mb-6">
                        <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">Preferências</p>
                        <h2 class="text-xl font-semibold text-slate-900">Notificações e segurança</h2>
                    </header>
                    <div class="space-y-4 text-sm text-slate-600">
                        <div class="flex items-center justify-between rounded-2xl border border-slate-100 px-4 py-3">
                            <div>
                                <p class="font-semibold text-slate-900">Resumo semanal</p>
                                <p class="text-xs text-slate-500">Recebe um email com o progresso das equipas.</p>
                            </div>
                            <span class="inline-flex h-8 items-center rounded-full bg-emerald-50 px-3 text-xs font-semibold text-emerald-600">Ativo</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-slate-100 px-4 py-3">
                            <div>
                                <p class="font-semibold text-slate-900">Alertas em tempo-real</p>
                                <p class="text-xs text-slate-500">Notificações críticas diretamente no painel.</p>
                            </div>
                            <span class="inline-flex h-8 items-center rounded-full bg-slate-100 px-3 text-xs font-semibold text-slate-500">Brevemente</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-slate-100 px-4 py-3">
                            <div>
                                <p class="font-semibold text-slate-900">Autenticação</p>
                                <p class="text-xs text-slate-500">Dá prioridade à verificação em dois fatores.</p>
                            </div>
                            <button class="inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white">Gerir</button>
                        </div>
                    </div>
                </article>
            </section>

            <section class="mt-10">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-slate-900">Projetos recentes</h2>
                    <a href="{{ route('projects') }}" class="text-sm font-medium text-atlas-500 hover:text-atlas-900">Ver todos</a>
                </div>
                <div class="mt-4 rounded-2xl border border-slate-200 bg-white">
                    <div class="divide-y divide-slate-100">
                        @forelse ($recentProjects as $project)
                            <div class="flex flex-col gap-2 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $project['name'] }}</p>
                                    <p class="text-sm text-slate-500">{{ \Illuminate\Support\Str::limit($project['description'], 90) }}</p>
                                </div>
                                <span class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $project['created_at'] ?? '—' }}</span>
                            </div>
                        @empty
                            <p class="px-6 py-8 text-center text-sm text-slate-500">Ainda não participas em projetos ativos. Junta-te ao primeiro através da área de projetos.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </main>
    </div>

    <div data-profile-modal class="fixed inset-0 z-50 hidden flex items-start justify-center overflow-y-auto bg-slate-900/70 px-4 py-6 sm:px-6 md:items-center">
        <div data-profile-modal-card class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-xl sm:my-8 max-h-[90vh] overflow-y-auto">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm text-slate-500">Editar perfil</p>
                    <h2 class="text-xl font-semibold text-slate-900">Atualiza os teus dados</h2>
                </div>
                <button type="button" data-close-profile-modal class="rounded-full bg-slate-100 px-3 py-1 text-slate-600 hover:bg-slate-200">Fechar</button>
            </div>
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <span class="text-sm font-medium text-slate-900">Foto de perfil</span>
                    <div class="mt-3 flex flex-wrap items-center gap-4">
                        <img
                            src="{{ $initialProfilePicUrl }}"
                            alt="Pré-visualização da foto de {{ $user->username }}"
                            class="h-16 w-16 rounded-full object-cover ring-2 ring-slate-200"
                            data-profile-picture-preview
                            data-profile-picture-default="{{ $defaultProfilePicUrl }}"
                        >
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-3">
                            <label for="profile-picture-input" class="inline-flex cursor-pointer items-center rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                                Selecionar imagem
                                <input
                                    id="profile-picture-input"
                                    type="file"
                                    name="profile_pic"
                                    accept="image/*"
                                    class="sr-only"
                                >
                            </label>
                            <button
                                type="button"
                                data-remove-profile-picture
                                class="inline-flex items-center rounded-2xl border border-rose-200 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 {{ $canRemoveProfilePic ? '' : 'opacity-50 cursor-not-allowed' }}"
                                {{ $canRemoveProfilePic ? '' : 'disabled' }}
                            >
                                Remover foto
                            </button>
                        </div>
                    </div>
                    <input type="hidden" name="remove_profile_pic" value="{{ old('remove_profile_pic', '0') }}" data-remove-profile-picture-input>
                    <p class="mt-2 text-xs text-slate-500">Formatos permitidos: JPG, PNG, SVG ou WebP até 2MB.</p>
                    @if ($hasPendingProfilePic)
                        <p class="mt-1 text-xs font-semibold text-amber-600">Guardar alterações vai aplicar esta nova foto.</p>
                    @endif
                    @error('profile_pic')
                        <p class="mt-2 text-sm text-rose-600" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="text-sm font-medium text-slate-900" for="profile-username">Nome de utilizador</label>
                    <input
                        id="profile-username"
                        type="text"
                        name="username"
                        value="{{ old('username', $user->username) }}"
                        maxlength="80"
                        autocomplete="username"
                        @class([
                            'mt-2 w-full rounded-2xl border px-4 py-2 text-slate-900 focus:outline-none focus:ring-2',
                            'border-rose-500 focus:ring-rose-400' => $errors->has('username'),
                            'border-slate-200 focus:ring-atlas-500' => ! $errors->has('username'),
                        ])
                    >
                    @error('username')
                        <p class="mt-2 text-sm text-rose-600" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="text-sm font-medium text-slate-900" for="profile-email">Email</label>
                    <input
                        id="profile-email"
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        autocomplete="email"
                        @class([
                            'mt-2 w-full rounded-2xl border px-4 py-2 text-slate-900 focus:outline-none focus:ring-2',
                            'border-rose-500 focus:ring-rose-400' => $errors->has('email'),
                            'border-slate-200 focus:ring-atlas-500' => ! $errors->has('email'),
                        ])
                    >
                    @error('email')
                        <p class="mt-2 text-sm text-rose-600" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <div class="rounded-2xl border border-slate-200 px-4 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-900">Password</p>
                            <p class="text-xs text-slate-500">Mantemos a password atual, a menos que peças para alterar.</p>
                        </div>
                        <button
                            type="button"
                            data-password-toggle
                            class="rounded-2xl border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50 {{ $showPasswordFields ? 'hidden' : '' }}"
                        >
                            Alterar password
                        </button>
                    </div>
                    <div
                        data-password-section
                        class="mt-4 space-y-4 {{ $showPasswordFields ? '' : 'hidden' }}"
                    >
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-slate-900" for="profile-current-password">Password atual</label>
                            <div class="relative">
                                <input
                                    id="profile-current-password"
                                    type="password"
                                    name="current_password"
                                    placeholder="Confirma a tua password atual"
                                    autocomplete="current-password"
                                    @class([
                                        'w-full rounded-2xl border px-4 py-2 pr-12 text-slate-900 focus:outline-none focus:ring-2',
                                        'border-rose-500 focus:ring-rose-400' => $errors->has('current_password'),
                                        'border-slate-200 focus:ring-atlas-500' => ! $errors->has('current_password'),
                                    ])
                                >
                                <button
                                    type="button"
                                    class="absolute inset-y-0 right-0 mr-3 flex items-center text-slate-500 hover:text-slate-800"
                                    data-password-visibility-toggle
                                    data-target="profile-current-password"
                                    aria-pressed="false"
                                    aria-label="Mostrar password atual"
                                >
                                    <i class="bi bi-eye-slash text-lg" aria-hidden="true"></i>
                                    <span class="sr-only">Alternar visibilidade</span>
                                </button>
                            </div>
                            <p class="mt-2 text-xs text-slate-500">Obrigatória apenas quando defines uma nova password.</p>
                            @error('current_password')
                                <p class="mt-2 text-sm text-rose-600" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-slate-900" for="profile-password">Nova password</label>
                            <div class="relative">
                                <input
                                    id="profile-password"
                                    type="password"
                                    name="password"
                                    placeholder="Mín. 8, maiúsculas, minúsculas, número e símbolo"
                                    autocomplete="new-password"
                                    minlength="8"
                                    pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\w\s]).{8,}"
                                    @class([
                                        'w-full rounded-2xl border px-4 py-2 pr-12 text-slate-900 focus:outline-none focus:ring-2',
                                        'border-rose-500 focus:ring-rose-400' => $errors->has('password'),
                                        'border-slate-200 focus:ring-atlas-500' => ! $errors->has('password'),
                                    ])
                                >
                                <button
                                    type="button"
                                    class="absolute inset-y-0 right-0 mr-3 flex items-center text-slate-500 hover:text-slate-800"
                                    data-password-visibility-toggle
                                    data-target="profile-password"
                                    aria-pressed="false"
                                    aria-label="Mostrar nova password"
                                >
                                    <i class="bi bi-eye-slash text-lg" aria-hidden="true"></i>
                                    <span class="sr-only">Alternar visibilidade</span>
                                </button>
                            </div>
                            <p class="mt-2 text-xs text-slate-500">Deixa em branco se não precisas de mudar a password. Requer pelo menos 8 caracteres, letras maiúsculas/minúsculas, número e símbolo.</p>
                            <ul class="mt-2 space-y-1 text-xs" data-password-criteria>
                                <li class="flex items-center gap-2 text-slate-500" data-criterion="length">
                                    <span class="inline-flex h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                                    Mínimo 8 caracteres
                                </li>
                                <li class="flex items-center gap-2 text-slate-500" data-criterion="uppercase">
                                    <span class="inline-flex h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                                    Pelo menos uma letra maiúscula
                                </li>
                                <li class="flex items-center gap-2 text-slate-500" data-criterion="lowercase">
                                    <span class="inline-flex h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                                    Pelo menos uma letra minúscula
                                </li>
                                <li class="flex items-center gap-2 text-slate-500" data-criterion="number">
                                    <span class="inline-flex h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                                    Pelo menos um número
                                </li>
                                <li class="flex items-center gap-2 text-slate-500" data-criterion="symbol">
                                    <span class="inline-flex h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                                    Pelo menos um símbolo
                                </li>
                            </ul>
                            @error('password')
                                <p class="mt-2 text-sm text-rose-600" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-900" for="profile-password-confirmation">Confirmar password</label>
                            <input
                                id="profile-password-confirmation"
                                type="password"
                                name="password_confirmation"
                                placeholder="Confirma a nova password"
                                autocomplete="new-password"
                                class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-slate-900 focus:outline-none focus:ring-2 focus:ring-atlas-500"
                            >
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-close-profile-modal class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600">Cancelar</button>
                    <button type="submit" class="rounded-2xl bg-atlas-500 px-5 py-2 text-sm font-semibold text-white hover:bg-atlas-900">Guardar alterações</button>
                </div>
            </form>
        </div>
    </div>
    @if ($errors->hasAny(['username', 'email', 'password', 'current_password', 'profile_pic']))
        <span id="profile-modal-open-on-error" class="hidden"></span>
    @endif
@endsection

@push('scripts')
    <script>
        const profileModal = document.querySelector('[data-profile-modal]');
        const openProfileButtons = document.querySelectorAll('[data-open-profile-modal]');
        const closeProfileButtons = document.querySelectorAll('[data-close-profile-modal]');
        const profileNameInput = document.getElementById('profile-username');
        const profilePictureInput = document.getElementById('profile-picture-input');
        const profilePicturePreview = document.querySelector('[data-profile-picture-preview]');
        const defaultProfilePictureUrl = profilePicturePreview?.dataset.profilePictureDefault;
        const removeProfilePictureInput = document.querySelector('[data-remove-profile-picture-input]');
        const removeProfilePictureButton = document.querySelector('[data-remove-profile-picture]');
        let profilePictureObjectUrl = null;
        const passwordToggle = document.querySelector('[data-password-toggle]');
        const passwordSection = document.querySelector('[data-password-section]');
        const passwordInput = document.getElementById('profile-password');
        const passwordCriteria = document.querySelector('[data-password-criteria]');

        const openProfileModal = () => {
            if (!profileModal) return;
            profileModal.classList.remove('hidden');
            profileModal.style.display = 'flex';
            setTimeout(() => profileNameInput?.focus(), 50);
            document.body.classList.add('overflow-hidden');
        };

        const closeProfileModal = () => {
            if (!profileModal) return;
            profileModal.classList.add('hidden');
            profileModal.style.display = 'none';
            document.body.classList.remove('overflow-hidden');
        };

        openProfileButtons.forEach(button => button.addEventListener('click', openProfileModal));
        closeProfileButtons.forEach(button => button.addEventListener('click', closeProfileModal));

        profileModal?.addEventListener('click', event => {
            if (event.target === profileModal) {
                closeProfileModal();
            }
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                closeProfileModal();
            }
        });

        if (document.getElementById('profile-modal-open-on-error')) {
            openProfileModal();
        }

        profilePictureInput?.addEventListener('change', () => {
            if (!profilePictureInput.files?.length || !profilePicturePreview) {
                return;
            }

            if (profilePictureObjectUrl) {
                URL.revokeObjectURL(profilePictureObjectUrl);
                profilePictureObjectUrl = null;
            }

            profilePictureObjectUrl = URL.createObjectURL(profilePictureInput.files[0]);
            profilePicturePreview.src = profilePictureObjectUrl;

            if (removeProfilePictureInput) {
                removeProfilePictureInput.value = '0';
            }

            if (removeProfilePictureButton) {
                removeProfilePictureButton.disabled = false;
                removeProfilePictureButton.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        });

        const showPasswordSection = () => {
            if (!passwordSection) return;
            passwordSection.classList.remove('hidden');
            passwordToggle?.classList.add('hidden');
            passwordSection.querySelector('input')?.focus();
        };

        passwordToggle?.addEventListener('click', showPasswordSection);

        document.querySelectorAll('[data-password-visibility-toggle]').forEach(button => {
            button.addEventListener('click', () => {
                const targetId = button.getAttribute('data-target');
                const input = document.getElementById(targetId);
                if (!input) return;

                const showPassword = input.type === 'password';
                input.type = showPassword ? 'text' : 'password';
                button.setAttribute('aria-pressed', String(showPassword));

                const icon = button.querySelector('i');
                if (icon) {
                    const isVisible = input.type === 'text';
                    icon.classList.toggle('bi-eye', isVisible);
                    icon.classList.toggle('bi-eye-slash', !isVisible);
                }
            });
        });

        const evaluatePasswordCriteria = value => {
            if (!passwordCriteria) return;

            const status = {
                length: value.length >= 8,
                uppercase: /[A-Z]/.test(value),
                lowercase: /[a-z]/.test(value),
                number: /\d/.test(value),
                symbol: /[^A-Za-z0-9]/.test(value),
            };

            Object.entries(status).forEach(([criterion, passed]) => {
                const item = passwordCriteria.querySelector(`[data-criterion="${criterion}"]`);
                if (!item) return;

                const dot = item.querySelector('span');
                item.classList.toggle('text-emerald-600', passed);
                item.classList.toggle('text-slate-500', !passed);
                if (dot) {
                    dot.classList.toggle('bg-emerald-500', passed);
                    dot.classList.toggle('bg-slate-300', !passed);
                }
            });
        };

        passwordInput?.addEventListener('input', event => {
            evaluatePasswordCriteria(event.target.value);
        });

        if (passwordInput) {
            evaluatePasswordCriteria(passwordInput.value || '');
        }

        removeProfilePictureButton?.addEventListener('click', () => {
            if (!profilePicturePreview || !defaultProfilePictureUrl) {
                return;
            }

            if (profilePictureObjectUrl) {
                URL.revokeObjectURL(profilePictureObjectUrl);
                profilePictureObjectUrl = null;
            }

            if (profilePictureInput) {
                profilePictureInput.value = '';
            }

            profilePicturePreview.src = defaultProfilePictureUrl;

            if (removeProfilePictureInput) {
                removeProfilePictureInput.value = '1';
            }

            removeProfilePictureButton.disabled = true;
            removeProfilePictureButton.classList.add('opacity-50', 'cursor-not-allowed');
        });
    </script>
@endpush
