@extends('layouts.front')
{{-- @section('subtitle', __('News')) --}}
@section('content')
    <!-- New Course -->
    <section class="page-content course-sec">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="add-course-header">
                        <h2>Add New Course</h2>
                        <div class="add-course-btns">
                            <ul class="nav">
                                <li>
                                    <a href="instructor-dashboard.html" class="btn btn-black">Back to Course</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="btn btn-success-dark">Save</a>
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
