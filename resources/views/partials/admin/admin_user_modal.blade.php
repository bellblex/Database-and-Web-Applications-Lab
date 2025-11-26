<div id="admin_user_modal"
     class="fixed inset-0 hidden z-50 items-center justify-center bg-slate-900/70 backdrop-blur-sm
">

    <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-lg">

        <h3 class="text-lg font-semibold mb-4 text-slate-900">Editar Utilizador</h3>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium">Username</label>
                <input id="modalUsername" type="text" data-focus
                       class="w-full rounded-xl border px-4 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium">Email</label>
                <input id="modalEmail" type="email"
                       class="w-full rounded-xl border px-4 py-2 text-sm">
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <button type="button"
                    id="modalCancel"
                    data-close-modal
                    class="px-4 py-2 rounded-xl border text-slate-700 hover:bg-slate-50">
                Cancelar
            </button>

            <button id="modalSave"
                    class="px-4 py-2 rounded-xl bg-atlas-500 text-white hover:bg-atlas-600">
                Guardar
            </button>
        </div>

    </div>
</div>
