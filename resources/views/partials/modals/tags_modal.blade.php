<div id="tags-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-2xl p-6 w-96">
        <h2 class="text-xl font-semibold mb-4">Gerir Tags do Projeto</h2>

        <form id="tagsForm">
            
            <div class="space-y-2">
                <label class="block text-sm font-medium">Adicionar Tag</label>
                <input type="text" name="tag_name" class="w-full border rounded px-3 py-2" placeholder="Nome da tag">
            </div>

            <div class="mt-4 flex justify-end gap-2">
                <button type="button" class="rounded-2xl bg-gray-200 px-4 py-2 hover:bg-gray-300" data-close-modal="tags-modal">Cancelar</button>
                <button type="submit" class="rounded-2xl bg-atlas-500 px-4 py-2 text-sm font-semibold text-white hover:bg-atlas-900">Adicionar</button>
            </div>
        </form>

        <hr class="my-4">

        <h3 class="text-sm font-semibold mb-2">Tags existentes</h3>
        <ul id="existingTags" class="space-y-1">
            
        </ul>
    </div>
</div>
