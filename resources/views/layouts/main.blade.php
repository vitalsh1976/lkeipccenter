<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->


    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app2.css') }}" rel="stylesheet">
</head>

@section('header')
@include('layouts.header')
@show
<div class="container-fluid">
    <div class="row">
        @section('left_sidebar')
        @include('layouts.left_sidebar')
        @show
        <div class="content col-md-7 col-lg-8">
            @yield('content')
        </div>
        @section('right_sidebar')
        @include('layouts.right_sidebar')
        @show
    </div>
</div>
@section('footer')
@include('layouts.footer')
<script src="{{ asset('js/app.js') }}?v2"></script>
@show
</body>

</html>