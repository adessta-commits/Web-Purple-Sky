<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>
    {{-- css --}}
    @include('layouts.partials.head-css')

</head>

<body>
    <header>

        @include('components.frontend.header')

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    </header>

    <main>

        @yield('konten')

        @include('components.beranda')

        @include('components.terbaru')

    </main>

    <footer>

        @include('components.frontend.footer')

    </footer>

    @include('layouts.partials.footer')

</body>
