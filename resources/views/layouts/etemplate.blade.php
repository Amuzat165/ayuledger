<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ \App\Support\LocaleManager::direction(app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <!-- Seo meta tag -->
    <meta name="author" content="mamun2074">
    <meta name="keywords"
        content="account, Accounting Software, balance sheet, cash flow, Cost Of Revenue, fixed asset schedule, ledger, multi branch, Profit Or Loss Account, receive payment, trial balance">
    <meta name="description"
        content="Sales, purchases, banking, inventory, payroll and 17 financial reports in one secure cloud workspace. AYULEDGERS — accounting that lives on.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="AYULEDGERS">
    <meta property="og:title" content="AYULEDGERS — Your books. Balanced. Forever.">
    <meta property="og:description" content="Cloud accounting for growing businesses: sales, purchases, banking, inventory and 17 reports in one workspace.">
    <meta property="og:url" content="https://ayuledgers.com/login">
    <meta property="og:image" content="https://ayuledgers.com/images/ayuledgers-share.jpg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="AYULEDGERS accounting dashboard">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="AYULEDGERS — Your books. Balanced. Forever.">
    <meta name="twitter:description" content="Cloud accounting for growing businesses: sales, purchases, banking, inventory and 17 reports in one workspace.">
    <meta name="twitter:image" content="https://ayuledgers.com/images/ayuledgers-share.jpg">
    <!-- End -->

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AYULEDGERS | Cloud Accounting Software for Growing Businesses</title>
    @include('shared.favicon')
    <link rel="stylesheet" type="text/css"
        href="{{ asset('asset/layout/fonts/font-awesome-4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('asset/layout/fonts/iconic/css/material-design-iconic-font.min.css') }}">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('asset/css/e-bootstrap.min.css') }}">
    {{-- Utility Css --}}
    <link rel="stylesheet" type="text/css" href="{{ asset('asset/layout/css/util.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('asset/layout/css/main.css') }}">
@if (\App\Support\LocaleManager::direction(app()->getLocale()) === 'rtl')
    <link rel="stylesheet" href="{{ asset('asset/css/style-rtl.css') }}">
    @endif

    <!-- Dynamic Company Color Override -->
    <style>
        <?php
            $companyColor = Config::get('settings.company_color', '#00897B');
        ?>
        .bg-cyan, .bg-teal {
            background-color: {{ $companyColor }} !important;
            color: #fff !important;
        }
    </style>
</head>

<body>
    <div>
        @yield('auth-body')
    </div>
    <!-- Jquery Core Js -->
    <script src="{{ asset('asset/layout/vendor/jquery/jquery-3.2.1.min.js') }}"></script>
    <script src="{{ asset('asset/layout/js/main.js') }}"></script>
</body>

</html>
