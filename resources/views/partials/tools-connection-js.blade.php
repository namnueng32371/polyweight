{{-- Vendor JS Files --}}
<script src="{{ asset('vendor/js/buttons.js') }}"></script>
<script src="{{ asset('vendor/js/app.bundle.js') }}"></script>
<!-- <script src="{{ asset('vendor/js/polymate.js') }}"></script> -->
{{-- <script src="{{ asset('resources/js/app.js') }}"></script> --}}
{{-- <script type="module" src="{{ mix('/js/app.js') }}"></script> --}}
@vite(['resources/js/app.js'])