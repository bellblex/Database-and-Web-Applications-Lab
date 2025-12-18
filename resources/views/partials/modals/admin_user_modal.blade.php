<div id="admin_user_modal"
     class="fixed inset-0 hidden z-50 items-center justify-center bg-slate-900/70 backdrop-blur-sm
">
            <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-lg">
                <h3 class="text-lg font-semibold text-slate-900 mb-4">Editar Utilizador</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Username</label>
                        <input type="text" id="modalUsername" class="mt-1 w-full rounded-xl border px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Email</label>
                        <input type="email" id="modalEmail" class="mt-1 w-full rounded-xl border px-4 py-2 text-sm">
                    </div>
                    <div class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Administrador</p>
                            <p class="text-xs text-slate-500">Pode gerir utilizadores e projetos</p>
                        </div>
                        <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600">
                            <input type="checkbox" id="modalIsAdmin" class="h-4 w-4 rounded border-slate-300 text-atlas-500 focus:ring-atlas-500" >
                        </label>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button id="modalCancel" class="px-4 py-2 rounded-xl border text-slate-700 hover:bg-slate-50">Cancelar</button>
                    <button id="modalSave" class="px-4 py-2 rounded-xl bg-atlas-500 text-white hover:bg-atlas-600">Guardar</button>
                </div>
            </div>
        </div>