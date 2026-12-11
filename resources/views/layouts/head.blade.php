<!-- Title -->
<title>@hasSection("title")@yield("title") | @endif{{ config("app.name") }}</title>

<!-- Favicon -->
@php($favicon = file_exists(public_path(config('app.logo'))) ? config('app.logo') : 'assets/images/favicon.ico')
<link rel="shortcut icon" href="{{ asset($favicon) }}" />

<!-- Font -->
<link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Poppins:200,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900">
@yield('css')
<!--- Style css -->
<link href="{{ URL::asset('assets/css/style.css') }}" rel="stylesheet">

<!--- Style css -->
@if (App::getLocale() == 'en')
    <link href="{{ URL::asset('assets/css/ltr.css') }}" rel="stylesheet">
@else
    <link href="{{ URL::asset('assets/css/rtl.css') }}" rel="stylesheet">
@endif
