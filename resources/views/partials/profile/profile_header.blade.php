<div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:gap-6">
        <img
            src="{{ $profilePicUrl }}"
            alt="Fotografia de perfil de {{ $user->username }}"
            class="h-20 w-20 rounded-3xl object-cover ring-4 ring-white shadow-lg"
        >
        <div class="flex flex-col gap-1">
            <p class="text-sm text-slate-500">Área pessoal</p>
            <h1 class="text-3xl font-semibold text-slate-900">Perfil e preferências</h1>
            <p class="text-sm text-slate-500">Mantém os teus dados atualizados.</p>
        </div>
    </div>
<!-- Button trigger modal  -->
<button type="button"    class="inline-flex h-12 items-center justify-center rounded-2xl bg-atlas-500 px-6 text-sm font-semibold text-white hover:bg-atlas-900"
  data-open-modal="profile_delete_confirmation">
  Eliminar Conta
</button>
    <button type="button"
            data-open-modal="profile-modal"
            class="inline-flex h-12 items-center justify-center rounded-2xl bg-atlas-500 px-6 text-sm font-semibold text-white hover:bg-atlas-900">
        Editar perfil
    </button>
</div>
