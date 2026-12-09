<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ \App\Support\LocaleManager::direction(app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <!-- Seo meta tag -->
    <meta name="author" content="mamun2074">
    <meta name="keywords" content="account, Accounting Software, balance sheet, cash flow, Cost Of Revenue, fixed asset schedule, ledger, multi branch, Profit Or Loss Account, receive payment, trial balance">
    <meta name="description" content="AYULEDGERS is a secure cloud accounting workspace for sales, purchases, banking, inventory, payroll and financial reporting.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- End -->



    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <?php $ApplicationName = Config::get('settings.company_name'); ?>

    <title>@yield('title', 'Welcome To | '.$ApplicationName)</title>

    @include('shared.favicon')
    <!-- Google Fonts -->

    <link href="{{ asset('asset/css/font-g/font-1.css') }}" rel="stylesheet"
          type="text/css">

    <link href="{{ asset('asset/css/font-g/icon-1.css') }}" rel="stylesheet" type="text/css">



    <!-- Bootstrap Core Css -->
    <link href="{{ asset('asset/plugins/bootstrap/css/bootstrap.css') }}" rel="stylesheet">

    <!-- Waves Effect Css -->
    <link href="{{ asset('asset/plugins/node-waves/waves.css') }}" rel="stylesheet"/>

    <!-- Animation Css -->
    <link href="{{ asset('asset/plugins/animate-css/animate.css') }}" rel="stylesheet"/>

    <!-- Custom Css -->
    <link href="{{ asset('asset/css/style.css') }}" rel="stylesheet">
@if (\App\Support\LocaleManager::direction(app()->getLocale()) === 'rtl')
    <link href="{{ asset('asset/css/style-rtl.css') }}" rel="stylesheet">
    @endif

    {{--Utility Css--}}
    <link rel="stylesheet" type="text/css" href="{{ asset('asset/layout/css/util.css') }}">

    <!-- Dynamic Company Color Override -->
    <style>
        <?php
            $companyColor = Config::get('settings.company_color', '#00897B');
            $hex = ltrim($companyColor, '#');
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 1, 2));
            $b = hexdec(substr($hex, 2, 2));
        ?>
        .bg-cyan, .bg-teal {
            background-color: {{ $companyColor }} !important;
            color: #fff !important;
        }
    </style>



</head>

<body class="login-page">
<div class="login-box">
    @yield('auth-body')
</div>

<!-- Jquery Core Js -->
<script src="{{ asset('asset/plugins/jquery/jquery.min.js') }}"></script>

<!-- Bootstrap Core Js -->
<script src="{{ asset('asset/plugins/bootstrap/js/bootstrap.js') }}"></script>

<!-- Waves Effect Plugin Js -->
<script src="{{ asset('asset/plugins/node-waves/waves.js') }}"></script>

<!-- Validation Plugin Js -->
<script src="{{ asset('asset/plugins/jquery-validation/jquery.validate.js') }}"></script>

<!-- Custom Js -->
<script src="{{ asset('asset/js/admin.js') }}"></script>
<script src="{{ asset('asset/js/pages/examples/sign-in.js') }}"></script>
</body>

</html>
