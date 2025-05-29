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
                    <!-- Overview -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card overview-card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3 d-flex">
                                            <div class="overview-box w-100">
                                                <div class="overview-icon">
                                                    <i class="fas fa-book"></i>
                                                </div>
                                                <div class="overview-content">
                                                    <h3>{{ $totalCourses }}</h3>
                                                    <p>Cours inscrits</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 d-flex">
                                            <div class="overview-box w-100">
                                                <div class="overview-icon">
                                                    <i class="fas fa-spinner"></i>
                                                </div>
                                                <div class="overview-content">
                                                    {{-- <h3>{{ $inProgressCourses }}</h3> --}}
                                                    <p>En cours</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 d-flex">
                                            <div class="overview-box w-100">
                                                <div class="overview-icon">
                                                    <i class="fas fa-check-circle"></i>
                                                </div>
                                                <div class="overview-content">
                                                    {{-- <h3>{{ $completedCourses }}</h3> --}}
                                                    <p>Terminés</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 d-flex">
                                            <div class="overview-box w-100">
                                                <div class="overview-icon">
                                                    <i class="fas fa-chart-line"></i>
                                                </div>
                                                <div class="overview-content">
                                                    {{-- <h3>{{ number_format($averageProgress, 1) }}%</h3> --}}
                                                    <p>Progression moyenne</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Overview -->

                    <div class="setting-widget">
                        <div class="setting-inner-header">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h4>Mes Cours</h4>
                                    <p>Continuez votre apprentissage là où vous vous êtes arrêté</p>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <a href="{{ route('courses.index') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-search me-1"></i>Découvrir plus de cours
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
