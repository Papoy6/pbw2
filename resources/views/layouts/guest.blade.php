<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/sass/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light">
    <div class="d.flex justify-content-center alight-item-center" style="min-height: 100vh">
        <div class="text-center position-absolute top-0 mt-4">
        </div>
        {{ $slot }}
    </div>
</body>
</html>