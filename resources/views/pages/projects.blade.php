@extends('layouts.app')

@section('content')
<section id="'projects'">
    {{-- Render each card using the partial --}}
    @each('partials.project', $projects, 'project')


</section>

@endsection