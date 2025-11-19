@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Projects</h1>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach ($projects as $project)
            <div class="col">
                @include('partials.proj_card', ['project' => $project])
            </div>
        @endforeach
    </div>
</div>
@endsection
