@if($projects->isEmpty())
    <div class="text-sm text-slate-500 mt-4">
        Nenhum projeto encontrado.
    </div>
@else
    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3 mt-4">
        @foreach ($projects as $project)
            @include('partials.projects.projectCard', ['project' => $project])
        @endforeach
    </div>
@endif
