@extends('layouts.back')
@section('title', __('Mes Cours'))
@section('breadcrumb', __('Mes Cours'))

@section('content')
    <!-- Page Content -->
    <div class="page-content">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                @include('back.sidebar')
                <!-- /Sidebar -->

                <!-- Courses Content -->
                <div class="col-xl-9 col-lg-8 col-md-12">
                    <div class="setting-widget">
                        <div class="setting-inner-header">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h4>Mes Cours</h4>
                                    <p>Tous les cours auxquels vous êtes inscrit</p>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <a href="{{ route('recommendations.index') }}" class="btn btn-primary btn-sm">
                                        <i class="bx bxs-bulb me-1"></i>Découvrir plus de cours
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="comman-space pb-0">
                            @livewire('courses-enrolled')
                        </div>
                    </div>
                </div>
                <!-- /Courses Content -->
            </div>
        </div>
    </div>
    <!-- /Page Content -->
@endsection


