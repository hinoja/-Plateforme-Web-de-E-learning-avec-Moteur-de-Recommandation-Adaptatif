@extends('layouts.back')
@section('title', 'Profile')
@section('breadcrumb', 'Profile')

@section('content')
    <!-- Page Content -->
    <div class="page-content">
        <div class="container">
            <div class="row">

                <!-- sidebar -->
                @include('back.sidebar')
                <!-- /Sidebar -->

                <!-- Student Profile -->
                <div class="col-xl-9 col-lg-9">

                    <div class="settings-widget card-details mb-0">
                        <div class="settings-menu p-0">
                            <div class="profile-heading">
                                <h3>My Profile</h3>
                            </div>
                            <div class="checkout-form personal-address">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="contact-info">
                                            <h6>First Name</h6>
                                            <p>{{ Auth::user()->first_name }}</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="contact-info">
                                            <h6>Last Name</h6>
                                            <p>{{ Auth::user()->last_name }}</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="contact-info">
                                            <h6>User Name</h6>
                                            <p>
                                                @if (Auth::user()->userable_type == 'App\Models\Learner')
                                                    Apprenant
                                                @elseif(Auth::user()->userable_type == 'App\Models\Instructor')
                                                    Instructeur
                                                @else
                                                    <!-- admin -->
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="contact-info">
                                            <h6>Email</h6>
                                            <p>{{ Auth::user()->email }}</p>
                                            {{-- <p><a href="https://dreamslms.dreamstechnologies.com/cdn-cgi/l/email-protection"
                                                    class="__cf_email__"
                                                    data-cfemail="e291969786878c9686878f8da2879a838f928e87cc818d8f">[email&#160;protected]</a>
                                            </p> --}}
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="contact-info">
                                            <h6>Phone Number</h6>
                                            <p>{{ Auth::user()->userable->phone }}</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="contact-info mb-0">
                                            <h6>Bio</h6>
                                            <p>{{ Auth::user()->userable->phone }}</p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Student Profile -->

            </div>
        </div>
    </div>
    <!-- /Page Content -->
@endsection
