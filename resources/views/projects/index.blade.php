@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Projects</h1>

    @foreach ($projects as $project)
        <div class="card mb-3">
            <div class="card-body">
                <h4>{{ $project->name }}</h4>
                <p>{{ $project->description }}</p>

                <small>
                    Created: {{ $project->created_at }}
                </small>
            </div>
        </div>
    @endforeach
</div>
@endsection
