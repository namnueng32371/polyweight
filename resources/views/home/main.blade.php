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

<body class="flex flex-col min-h-screen">
    <div class="flex-grow">
        {{-- Navmenu --}}
        @include('partials.navmenu')
        {{-- End Navmenu --}}
        {{-- Sidebar Backdrop --}}
        <div id="sidebarBackdrop" class="fixed inset-0 z-10 hidden bg-gray-900 opacity-50"></div>

        <div class="flex pt-16 overflow-hidden bg-white h-[calc(106vh-4rem)]">
            <!-- ปรับความสูงให้เต็มพื้นที่ -->
            {{-- Sidebar --}}
            @include('partials.sidebar')
            {{-- End Sidebar --}}

            {{-- Main Content --}}

            <div id="main-content" class="relative flex flex-col flex-1 h-full overflow-y-auto bg-gray-50 lg:ml-64">
                {{-- เนื้อหาหลัก (ขยายเต็มพื้นที่) --}}
                <main>
                    @yield('content')
                </main>

                {{-- Footer (อยู่ใน main-content และติดล่างเสมอ) --}}
                <footer class="mt-auto">
                    @include('partials.footer')
                </footer>
            </div>
        </div>
    </div>

    {{-- JS --}}
    @include('partials.tools-connection-js')
    {{-- End JS --}}
</body>

</html>