<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from dreamslms.dreamstechnologies.com/html/course-grid.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 03 Feb 2025 15:58:36 GMT -->

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Dreams LMS</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.svg') }}">

    <!-- Theme Settings Js -->
    <script src="{{ asset('assets/js/theme-script.js') }}" type="ae67a6128459ff3637240cf7-text/javascript"></script>


    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">

    <!-- Select2 CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">

    <!-- Feathericon CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/feather.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @stack('css')
    @livewireStyles()

</head>

<body>
    @stack('styles')

    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Header -->
        @include('includes.front.header')
        <!-- /Header -->

        <!-- Breadcrumb -->
        @include('includes.front.breadcrumb')
        <!-- /Breadcrumb -->

        <!-- Course  content -->
        <div class="main-content">
            <!-- Notifications -->
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        @include('includes.front.notifications')
                    </div>
                </div>
            </div>
            @yield('content')
        </div>

        <!-- /Course -->

        <!-- Footer -->
        @include('includes.front.footer')
        <!-- /Footer -->

    </div>
    <!-- /Main Wrapper -->

    <!-- jQuery -->
    <script data-cfasync="false" src="{{ asset('assets/plugins/email-decode.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}" type="ae67a6128459ff3637240cf7-text/javascript"></script>

    <!-- Bootstrap Core JS -->
    <script src="{{  asset('assets/js/bootstrap.bundle.min.js') }}" type="ae67a6128459ff3637240cf7-text/javascript"></script>
    <!-- Select2 JS -->
    <script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}" type="ae67a6128459ff3637240cf7-text/javascript"></script>

    <!-- Sticky Sidebar JS -->
    <script src="{{ asset('assets/plugins/theia-sticky-sidebar/ResizeSensor.js') }}"
        type="ae67a6128459ff3637240cf7-text/javascript"></script>
    <script src="{{ asset('assets/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js') }}"
        type="ae67a6128459ff3637240cf7-text/javascript"></script>

    <!-- Custom JS -->
    <script src="{{ asset('assets/js/script.js') }}" type="ae67a6128459ff3637240cf7-text/javascript"></script>

    <script src="{{ asset('assets/plugins/rocket-loader.min.js') }}" data-cf-settings="ae67a6128459ff3637240cf7-|49" defer>
    </script>
    <script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
        integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
        data-cf-beacon='{"rayId":"90c39cbf6c67eef7","version":"2025.1.0","serverTiming":{"name":{"cfExtPri":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"3ca157e612a14eccbb30cf6db6691c29","b":1}'
        crossorigin="anonymous"></script>

    @livewireScripts()
    @stack('js')

</body>


<!-- Mirrored from dreamslms.dreamstechnologies.com/html/course-grid.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 03 Feb 2025 15:58:36 GMT -->

</html>
