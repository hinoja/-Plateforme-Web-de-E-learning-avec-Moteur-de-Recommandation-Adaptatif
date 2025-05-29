@extends('layouts.front')

@section('title', __('Liste des Cours'))
@section('content')
    <section class="course-content">
        <div class="container">
            <div class="row">
                @livewire('courses.manage-courses')
            </div>
        </div>
    </section>
@endsection

