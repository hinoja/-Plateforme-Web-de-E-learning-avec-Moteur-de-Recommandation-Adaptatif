@extends('layouts.back')
@section('title', __('Mes Favoris'))
@section('breadcrumb', __('Mes Favoris'))

@section('content')
    <!-- Page Content -->
    <div class="page-content">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                @include('back.sidebar')
                <!-- /Sidebar -->

                <!-- Favorites Content -->
                <div class="col-xl-9 col-lg-8 col-md-12">
                    <div class="setting-widget">
                        <div class="setting-inner-header">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h4>Mes Favoris</h4>
                                    <p>Les cours que vous avez ajoutés à vos favoris</p>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <a href="{{ route('recommendations.index') }}" class="btn btn-primary btn-sm">
                                        <i class="bx bxs-bulb me-1"></i>Voir mes recommandations
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="comman-space pb-0">
                            @livewire('courses-favorites')
                        </div>
                    </div>
                </div>
                <!-- /Favorites Content -->
            </div>
        </div>
    </div>
    <!-- /Page Content -->
@endsection