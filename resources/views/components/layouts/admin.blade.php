<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="apple-touch-icon" sizes="76x76" href="{{asset('assets/admin/img/pilates2.png')}}">
  <link rel="icon" type="image/png" href="{{asset('assets/admin/img/pilates2.png')}}">
  <title>
    {{ __('Référence Pilates') }}
  </title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="{{asset('assets/admin/css/nucleo-icons.css')}}" rel="stylesheet" />
  <link href="{{asset('assets/admin/css/nucleo-svg.css')}}" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link href="{{asset('assets/admin/css/nucleo-svg.css')}}" rel="stylesheet" />
  <!-- CSS Files -->
    @livewireStyles
    <link id="pagestyle" href="{{asset('assets/admin/css/soft-ui-dashboard.css?v=1.0.8')}}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">

</head>


<body class="g-sidenav-show bg-gray-200">
    <x-includes.admin.navs.sidebar/>
    <main class="main-content position-relative border-radius-lg">
        <x-includes.admin.navs.navbar/>
        <div class="min-height-500 container-fluid">
            {{ $slot }}
        </div>
        <x-includes.admin.navs.footer/>
    </main>


    <link href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    @stack('js')
    @livewireScripts

  <!--   Core JS Files   -->

    <script src="{{asset('assets/admin/js/core/popper.min.js')}}"></script>
    <script src="{{asset('assets/admin/js/core/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/admin/js/plugins/perfect-scrollbar.min.js')}}"></script>
    <script src="{{asset('assets/admin/js/plugins/smooth-scrollbar.min.js')}}"></script>

  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = {
        damping: '0.5'
      }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
  </script>
  <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="{{asset('assets/admin/js/soft-ui-dashboard.min.js')}}"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.2.3/dist/ionicons/ionicons.esm.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
</body>

</html>
