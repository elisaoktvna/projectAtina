<!DOCTYPE html>
<html lang="en">

<head>
    <title>MARKETING - ATINA</title>

    <!-- Meta -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="" />
    <meta name="keywords" content="">
    <meta name="author" content="Phoenixcoded" />

    <!-- Favicon icon -->
    <link rel="icon" href="{{ asset('layoutmarketing/images/favicon.ico') }}" type="image/x-icon">

    <!-- vendor css -->
    <link rel="stylesheet" href="{{ asset('layoutmarketing/css/style.css') }}">

    {{-- icon --}}
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
        integrity="sha512-…[integrity hash perlu diperoleh manual]…"
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    />

</head>

<body>
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->

    <!-- [ navigation menu ] start -->
    @include('layout.marketing.sidebar')
    <!-- [ navigation menu ] end -->

    <!-- [ Header ] start -->
    @include('layout.marketing.navbar')
    <!-- [ Header ] end -->

    <!-- [ Main Content ] start -->

    <div class="pcoded-main-container">
        <div class="pcoded-content">


        {{-- Notifikasi Error dari Middleware --}}
    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Akses Ditolak',
                text: '{{ session('error') }}',
            });
        </script>
    @endif

        @yield('utama')

        </div>
    </div>
    <!-- [ Main Content ] end -->

    <!-- Required Js -->
    <script src="{{ asset('layoutmarketing/js/vendor-all.min.js') }}"></script>
    <script src="{{ asset('layoutmarketing/js/plugins/bootstrap.min.js') }}"></script>
    <script src="{{ asset('layoutmarketing/js/ripple.js') }}"></script>
    <script src="{{ asset('layoutmarketing/js/pcoded.min.js') }}"></script>

    <!-- Apex Chart -->
    <script src="{{ asset('layoutmarketing/js/plugins/apexcharts.min.js') }}"></script>

    <!-- custom-chart js -->
    <script src="{{ asset('layoutmarketing/js/pages/dashboard-main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>

</html>
