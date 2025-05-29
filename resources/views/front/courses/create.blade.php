@extends('layouts.front')
@section('title', "Ajouter un nouveau cours")
@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/trix/1.3.1/trix.min.css" />
@endpush
@section('content')
    <!-- New Course -->
    <section class="page-content course-sec">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="add-course-header">
                        <h2>{{ __('Ajouter un nouveau cours') }}</h2>
                        <div class="add-course-btns">
                            <ul class="nav">
                                <li>
                                    <a href="{{ route('instructor.courses') }}" class="btn btn-black">Retour aux cours</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            @livewire('courses.create')
        </div>
    </section>
    <!-- /New Course -->
@endsection
@push('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/trix/1.3.1/trix.min.js"></script>
@endpush
