@foreach ($projects as $project)
    @include('partials.projects.projectCard', ['project' => $project])
@endforeach
