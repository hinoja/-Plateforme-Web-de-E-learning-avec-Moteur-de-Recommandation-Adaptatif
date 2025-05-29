@extends('layouts.front')

@section('title', 'Mes cours')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Mes cours</h1>
            @livewire('courses-enrolled')
        </div>
    </div>
</div>
@endsection
