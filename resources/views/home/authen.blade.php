<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- Meta Tag สำหรับ CSRF -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite('resources/css/app.css')
    <title>Poly-Weight</title>
    {{-- JS --}}
    @include('partials.tools-connection-css')
    {{-- End JS --}}

</head>

<body class="bg-gray-200">
    <div class="">
        <main>
            @yield('content')
        </main>
    </div>

    {{-- Footer --}}
    <div class="">
        @include('partials.footer')
    </div>
    {{-- End Footer --}}

    {{-- JS --}}
    @include('partials.tools-connection-js')
    {{-- End JS --}}
    </div>
</body>

</html>
